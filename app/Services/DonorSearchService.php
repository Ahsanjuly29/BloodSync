<?php

namespace App\Services;

use App\Models\Location;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class DonorSearchService
{
    /**
     * Search for donors based on filters.
     */
    public function searchDonors(array $filters): LengthAwarePaginator
    {
        // Eager load location to avoid N+1 queries
        $query = User::query()->with('location');

        // Only search for active and available donors
        $query->where('status', true)->available();

        // Filter by Blood Group
        if (! empty($filters['blood_group'])) {
            $query->where('blood_group', $filters['blood_group']);
        }

        // Determine the deepest selected location for filtering
        $locationId = $filters['upazila_id'] ?? $filters['district_id'] ?? $filters['division_id'] ?? null;

        if ($locationId) {
            // Get all descendant location IDs to ensure we catch donors registered in nested areas
            $locationIds = $this->getAllDescendantLocationIds($locationId);
            $query->whereIn('location_id', $locationIds);
        }

        // Return paginated results (10 per page)
        return $query->latest()->paginate(10);
    }

    /**
     * Recursively fetch all child location IDs for a given parent ID.
     *
     * @param  int  $parentId
     */
    private function getAllDescendantLocationIds($parentId): array
    {
        $ids = [$parentId];
        $children = Location::query()->where('parent_id', $parentId)->pluck('id')->toArray();

        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getAllDescendantLocationIds($childId));
        }

        return $ids;
    }
}
