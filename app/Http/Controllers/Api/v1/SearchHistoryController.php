<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchHistory\StoreSearchHistoryRequest;
use App\Http\Requests\SearchHistory\BulkDeleteSearchHistoryRequest;
use App\Http\Resources\SearchHistoryResource;
use App\Models\SearchHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SearchHistoryController extends Controller
{
    /**
     * Display a listing of the user's search history.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $histories = SearchHistory::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get(); // Use get() instead of paginate() for simpler response

            return response()->json([
                'success' => true,
                'data' => SearchHistoryResource::collection($histories),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch search history: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch search history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created search history.
     *
     * @param StoreSearchHistoryRequest $request
     * @return JsonResponse
     */
    public function store(StoreSearchHistoryRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            
            // Check if this IP already exists for the user
            $existing = SearchHistory::where('user_id', Auth::id())
                ->where('ip_address', $validated['ip_address'])
                ->first();

            if ($existing) {
                // Update existing record
                $existing->update([
                    'city' => $validated['city'] ?? $existing->city,
                    'region' => $validated['region'] ?? $existing->region,
                    'country' => $validated['country'] ?? $existing->country,
                    'loc' => $validated['loc'] ?? $existing->loc,
                    'postal' => $validated['postal'] ?? $existing->postal,
                    'timezone' => $validated['timezone'] ?? $existing->timezone,
                    'org' => $validated['org'] ?? $existing->org,
                    'raw_data' => $validated['raw_data'] ?? $existing->raw_data,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Search history updated successfully',
                    'data' => new SearchHistoryResource($existing),
                ], 200);
            }

            // Create new record
            $history = SearchHistory::create([
                'user_id' => Auth::id(),
                'ip_address' => $validated['ip_address'],
                'city' => $validated['city'] ?? null,
                'region' => $validated['region'] ?? null,
                'country' => $validated['country'] ?? null,
                'loc' => $validated['loc'] ?? null,
                'postal' => $validated['postal'] ?? null,
                'timezone' => $validated['timezone'] ?? null,
                'org' => $validated['org'] ?? null,
                'raw_data' => $validated['raw_data'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Search history created successfully',
                'data' => new SearchHistoryResource($history),
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create search history: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create search history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified search history.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $history = SearchHistory::where('user_id', Auth::id())->find($id);

            if (!$history) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search history not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new SearchHistoryResource($history),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch search history: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch search history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified search history.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $history = SearchHistory::where('user_id', Auth::id())->find($id);

            if (!$history) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search history not found',
                ], 404);
            }

            $history->delete();

            return response()->json([
                'success' => true,
                'message' => 'Search history deleted successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete search history: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete search history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete search histories.
     *
     * @param BulkDeleteSearchHistoryRequest $request
     * @return JsonResponse
     */
    public function bulkDestroy(BulkDeleteSearchHistoryRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            
            $deleted = SearchHistory::where('user_id', Auth::id())
                ->whereIn('id', $validated['ids'])
                ->delete();

            return response()->json([
                'success' => true,
                'message' => "{$deleted} search history items deleted successfully",
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to bulk delete search history: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete search history items',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear all search history for the authenticated user.
     *
     * @return JsonResponse
     */
    public function clearAll(): JsonResponse
    {
        try {
            $deleted = SearchHistory::where('user_id', Auth::id())->delete();

            return response()->json([
                'success' => true,
                'message' => "All search history cleared successfully",
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to clear search history: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear search history',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}