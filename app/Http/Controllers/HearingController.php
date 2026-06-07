<?php

namespace App\Http\Controllers;

use App\Models\Hearing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HearingController extends Controller
{
    /**
     * List all hearings with filters.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Hearing::with('legalCase.client');

        if ($request->has('status') && $request->status) {
            $query->byStatus($request->status);
        }

        if ($request->has('case_id') && $request->case_id) {
            $query->where('case_id', $request->case_id);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->where('hearing_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->where('hearing_date', '<=', $request->date_to);
        }

        $sortBy = $request->get('sort_by', 'hearing_date');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $hearings = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $hearings,
        ]);
    }

    /**
     * Store a new hearing.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'case_id' => 'required|exists:legal_cases,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'hearing_date' => 'required|date|after_or_equal:today',
            'hearing_time' => 'required|string',
            'location' => 'required|string|max:255',
            'court_room' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ], [
            'case_id.required' => 'El caso es obligatorio.',
            'case_id.exists' => 'El caso seleccionado no existe.',
            'title.required' => 'El título de la audiencia es obligatorio.',
            'hearing_date.required' => 'La fecha de audiencia es obligatoria.',
            'hearing_date.after_or_equal' => 'La fecha debe ser hoy o posterior.',
            'hearing_time.required' => 'La hora es obligatoria.',
            'location.required' => 'La ubicación es obligatoria.',
        ]);

        $validated['status'] = 'scheduled';
        $hearing = Hearing::create($validated);
        $hearing->load('legalCase');

        return response()->json([
            'success' => true,
            'message' => 'Audiencia creada exitosamente',
            'data' => $hearing,
        ], 201);
    }

    /**
     * Show a specific hearing.
     */
    public function show(Hearing $hearing): JsonResponse
    {
        $hearing->load('legalCase.client');

        return response()->json([
            'success' => true,
            'data' => $hearing,
        ]);
    }

    /**
     * Update a hearing.
     */
    public function update(Request $request, Hearing $hearing): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'hearing_date' => 'sometimes|date',
            'hearing_time' => 'sometimes|string',
            'location' => 'sometimes|string|max:255',
            'court_room' => 'nullable|string|max:100',
            'status' => 'sometimes|in:scheduled,completed,postponed,cancelled',
            'result' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $hearing->update($validated);
        $hearing->load('legalCase');

        return response()->json([
            'success' => true,
            'message' => 'Audiencia actualizada exitosamente',
            'data' => $hearing,
        ]);
    }

    /**
     * Delete a hearing.
     */
    public function destroy(Hearing $hearing): JsonResponse
    {
        $hearing->delete();

        return response()->json([
            'success' => true,
            'message' => 'Audiencia eliminada exitosamente',
        ]);
    }

    /**
     * Get upcoming hearings.
     */
    public function upcoming(): JsonResponse
    {
        $hearings = Hearing::with('legalCase.client')
            ->upcoming()
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $hearings,
        ]);
    }

    /**
     * Get today's hearings.
     */
    public function today(): JsonResponse
    {
        $hearings = Hearing::with('legalCase.client')
            ->today()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $hearings,
        ]);
    }
}
