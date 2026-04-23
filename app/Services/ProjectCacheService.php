<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\Project;

class ProjectCacheService
{
    /* ============================================================
     |  PRIVATE PROJECT LIST (AUTHENTICATED USER)
     |============================================================ */
    public function userProjects($userId, $queryString)
    {
        $key = "private_projects_{$userId}_{$queryString}";

        return Cache::remember($key, 60, function () use ($userId) {

            $query = Project::where('uid', $userId);

            if (request()->filled('title')) {
                $query->where('title', 'LIKE', '%' . request('title') . '%');
            }

            if (request()->filled('start_date')) {
                $query->whereDate('start_date', request('start_date'));
            }

            if (request()->filled('description')) {
                $query->where('short_description', 'LIKE', '%' . request('description') . '%');
            }

            if (request()->filled('phase')) {
                $query->where('phase', request('phase'));
            }

            return $query
                ->orderBy('start_date', 'asc')
                ->paginate(12)
                ->withQueryString();
        });
    }


    /* ============================================================
     |  PUBLIC PROJECT LIST
     |============================================================ */
    public function publicProjects($queryString)
    {
        $key = "public_projects_{$queryString}";

        return Cache::remember($key, 300, function () {

            $query = Project::with('user');

            if (request()->filled('title')) {
                $query->where('title', 'LIKE', '%' . request('title') . '%');
            }

            if (request()->filled('start_date')) {
                $query->whereDate('start_date', request('start_date'));
            }

            if (request()->filled('description')) {
                $query->where('short_description', 'LIKE', '%' . request('description') . '%');
            }

            if (request()->filled('phase')) {
                $query->where('phase', request('phase'));
            }

            return $query
                ->orderBy('start_date', 'asc')
                ->paginate(12)
                ->withQueryString();
        });
    }


    /* ============================================================
     |  PRIVATE PROJECT DETAILS
     |============================================================ */
    public function privateProjectDetails($pid, $userId)
    {
        $key = "private_project_{$pid}_{$userId}";

        return Cache::remember($key, 120, function () use ($pid, $userId) {
            return Project::where('pid', $pid)
                ->where('uid', $userId)
                ->firstOrFail();
        });
    }


    /* ============================================================
     |  PUBLIC PROJECT DETAILS
     |============================================================ */
    public function publicProjectDetails($pid)
    {
        $key = "public_project_{$pid}";

        return Cache::remember($key, 300, function () use ($pid) {
            return Project::with('user')
                ->where('pid', $pid)
                ->firstOrFail();
        });
    }


    /* ============================================================
     |  INVALIDATION (NO TAGS)
     |============================================================ */
    public function invalidateProject($project)
    {
        // Clear all private caches for this user
        Cache::flush(); // safest non-tag invalidation

        // If you want more granular invalidation without flushing everything,
        // I can generate a key-tracking system for you.
    }
}
