<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLegalCaseRequest;
use App\Http\Requests\UpdateLegalCaseRequest;
use App\Models\LegalCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LegalCaseController extends Controller
{
    /**
     * List all cases with filters and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $query = LegalCase::with(['client', 'lawyer']);

        // Filters
        if ($request->has('status') && $request->status) {
            $query->byStatus($request->status);
        }

        if ($request->has('case_type') && $request->case_type) {
            $query->byType($request->case_type);
        }

        if ($request->has('priority') && $request->priority) {
            $query->byPriority($request->priority);
        }

        if ($request->has('lawyer_id') && $request->lawyer_id) {
            $query->forLawyer($request->lawyer_id);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('case_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $cases = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $cases,
        ]);
    }

    /**
     * Store a new case.
     */
    public function store(StoreLegalCaseRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['case_number'] = LegalCase::generateCaseNumber();

        $case = LegalCase::create($data);
        $case->load(['client', 'lawyer']);

        return response()->json([
            'success' => true,
            'message' => 'Caso creado exitosamente',
            'data' => $case,
        ], 201);
    }

    /**
     * Show a specific case.
     */
    public function show(LegalCase $legalCase): JsonResponse
    {
        $legalCase->load(['client', 'lawyer', 'hearings']);

        return response()->json([
            'success' => true,
            'data' => $legalCase,
        ]);
    }

    /**
     * Update a case.
     */
    public function update(UpdateLegalCaseRequest $request, LegalCase $legalCase): JsonResponse
    {
        $legalCase->update($request->validated());
        $legalCase->load(['client', 'lawyer']);

        return response()->json([
            'success' => true,
            'message' => 'Caso actualizado exitosamente',
            'data' => $legalCase,
        ]);
    }

    /**
     * Delete a case.
     */
    public function destroy(LegalCase $legalCase): JsonResponse
    {
        $legalCase->delete();

        return response()->json([
            'success' => true,
            'message' => 'Caso eliminado exitosamente',
        ]);
    }

    /**
     * Get case statistics for dashboard.
     */
    public function statistics(): JsonResponse
    {
        $totalCases = LegalCase::count();
        $activeCases = LegalCase::active()->count();
        $closedCases = LegalCase::byStatus('closed')->count();

        $byType = LegalCase::selectRaw('case_type, COUNT(*) as count')
            ->groupBy('case_type')
            ->pluck('count', 'case_type');

        $byStatus = LegalCase::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $byPriority = LegalCase::selectRaw('priority, COUNT(*) as count')
            ->groupBy('priority')
            ->pluck('count', 'priority');

        $recentCases = LegalCase::with(['client', 'lawyer'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_cases' => $totalCases,
                'active_cases' => $activeCases,
                'closed_cases' => $closedCases,
                'by_type' => $byType,
                'by_status' => $byStatus,
                'by_priority' => $byPriority,
                'recent_cases' => $recentCases,
            ],
        ]);
    }
}
