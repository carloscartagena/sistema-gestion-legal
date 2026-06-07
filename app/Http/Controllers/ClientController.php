<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * List all clients with search and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Client::withCount('cases');

        if ($request->has('search') && $request->search) {
            $query->search($request->search);
        }

        if ($request->has('client_type') && $request->client_type) {
            $query->byType($request->client_type);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $clients = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $clients,
        ]);
    }

    /**
     * Store a new client.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'client_type' => 'required|in:natural,juridica',
            'document_type' => 'required|in:CI,NIT,pasaporte,otro',
            'document_number' => 'required|string|max:50|unique:clients',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'company_name' => 'nullable|required_if:client_type,juridica|string|max:255',
            'company_nit' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ], [
            'first_name.required' => 'El nombre es obligatorio.',
            'last_name.required' => 'El apellido es obligatorio.',
            'client_type.required' => 'El tipo de cliente es obligatorio.',
            'document_type.required' => 'El tipo de documento es obligatorio.',
            'document_number.required' => 'El número de documento es obligatorio.',
            'document_number.unique' => 'Este número de documento ya está registrado.',
            'company_name.required_if' => 'El nombre de empresa es obligatorio para personas jurídicas.',
        ]);

        $client = Client::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cliente creado exitosamente',
            'data' => $client,
        ], 201);
    }

    /**
     * Show a specific client.
     */
    public function show(Client $client): JsonResponse
    {
        $client->load(['cases.lawyer']);

        return response()->json([
            'success' => true,
            'data' => $client,
        ]);
    }

    /**
     * Update a client.
     */
    public function update(Request $request, Client $client): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'client_type' => 'sometimes|in:natural,juridica',
            'document_type' => 'sometimes|in:CI,NIT,pasaporte,otro',
            'document_number' => 'sometimes|string|max:50|unique:clients,document_number,' . $client->id,
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'company_name' => 'nullable|string|max:255',
            'company_nit' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $client->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cliente actualizado exitosamente',
            'data' => $client,
        ]);
    }

    /**
     * Delete a client (prevent if active cases exist).
     */
    public function destroy(Client $client): JsonResponse
    {
        $activeCases = $client->cases()
            ->whereNotIn('status', ['closed', 'archived'])
            ->count();

        if ($activeCases > 0) {
            return response()->json([
                'success' => false,
                'message' => "No se puede eliminar el cliente porque tiene {$activeCases} caso(s) activo(s).",
            ], 422);
        }

        $client->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cliente eliminado exitosamente',
        ]);
    }
}
