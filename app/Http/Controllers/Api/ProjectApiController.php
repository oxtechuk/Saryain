<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Project::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderByDesc('year')
            ->orderByDesc('id');

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($request->filled('emirate')) {
            $query->where('emirate', $request->string('emirate')->toString());
        }

        if ($request->filled('search')) {
            $term = mb_strtolower($request->string('search')->toString());
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(title) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(summary) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(city) LIKE ?', ["%{$term}%"]);
            });
        }

        $projects = $query->get()->map(fn (Project $project) => $project->toApiArray());

        return response()->json(['data' => $projects]);
    }

    public function show(string $idOrSlug): JsonResponse
    {
        $project = Project::query()
            ->where('is_published', true)
            ->where(function ($q) use ($idOrSlug) {
                if (is_numeric($idOrSlug)) {
                    $q->where('id', (int) $idOrSlug)->orWhere('slug', $idOrSlug);
                } else {
                    $q->where('slug', $idOrSlug);
                }
            })
            ->first();

        if (! $project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        $project->increment('views_count');

        return response()->json(['data' => $project->fresh()->toApiArray()]);
    }
}
