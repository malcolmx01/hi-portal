<?php

namespace App\Services;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ActivityForDashboardService
{
    private const STATUS_POSTPONED = 4;

    /** Roles that can see every activity. */
    private const ROLES_VIEW_ALL = 'superadministrator|meal-manager|meal-officer|activity-viewer';

    /** Role that can see its project's activities plus its own. */
    private const ROLE_VIEW_PROJECT = 'activity-manager';

    private const RELATIONS = ['participants', 'project', 'manager', 'activitydesign'];

    public function __construct(private Activity $activity)
    {
    }

    /*
    |--------------------------------------------------------------------------
    | Listing
    |--------------------------------------------------------------------------
    | 
    */

    public function validateUserRole($filter): Collection
    {
        return $this->fetch($this->queryForCurrentUser($filter));
    }

    public function all($filter): Collection
    {
        return $this->fetch($this->filteredQuery($filter));
    }

    public function getByProjectId($filter): Collection
    {
        return $this->fetch($this->forProject($this->filteredQuery($filter)));
    }

    public function getByUserId($filter): Collection
    {
        return $this->fetch($this->forUser($this->filteredQuery($filter)));
    }

    /*
    |--------------------------------------------------------------------------
    | Counting
    |--------------------------------------------------------------------------
    */

    public function countByUserRole($filter = null): int
    {
        return $this->queryForCurrentUser($filter)->count();
    }

    public function countAll($filter = null): int
    {
        return $this->filteredQuery($filter)->count();
    }

    public function countByProjectId($filter = null): int
    {
        return $this->forProject($this->filteredQuery($filter))->count();
    }

    public function countByUserId($filter = null): int
    {
        return $this->forUser($this->filteredQuery($filter))->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Query building
    |--------------------------------------------------------------------------
    */

    /**
     * Filtered query restricted to what the authenticated user may see.
     */
    private function queryForCurrentUser($filter): Builder
    {
        $user = auth()->user();
        $query = $this->filteredQuery($filter);

        if ($user->hasRole(self::ROLES_VIEW_ALL)) {
            return $query;
        }

        if ($user->hasRole(self::ROLE_VIEW_PROJECT)) {
            return $this->forProject($query);
        }

        return $this->forUser($query);
    }

    /**
     * Activities in the user's project, or owned by the user.
     * Grouped in a closure so the OR can't leak into other conditions.
     */
    private function forProject(Builder $query): Builder
    {
        $user = auth()->user();

        return $query->where(function (Builder $q) use ($user) {
            $q->where('project_id', $user->project_id)
                ->orWhere('user_id', $user->id);
        });
    }

    private function forUser(Builder $query): Builder
    {
        return $query->where('user_id', auth()->id());
    }

    /**
     * Supported filters: postponed, previous, upcoming.
     * Anything else, including an empty value, means "ongoing"
     * (not postponed, started on or before today, ending today or later).
     */
    private function filteredQuery($filter): Builder
    {
        $query = $this->activity->newQuery();

        if ($filter === 'postponed') {
            return $query->where('status_id', self::STATUS_POSTPONED);
        }

        $today = today()->toDateString();
        $query->where('status_id', '!=', self::STATUS_POSTPONED);

        return match ($filter) {
            'previous' => $query->whereDate('end_date', '<', $today),
            'upcoming' => $query->whereDate('start_date', '>', $today),
            default => $query
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today),
        };
    }

    private function fetch(Builder $query): Collection
    {
        return $query
            ->with(self::RELATIONS)
            ->orderBy('start_date', 'desc')
            ->get();
    }
}