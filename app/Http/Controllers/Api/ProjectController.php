<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Http\Resources\ProjectResource;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Projects fetched successfully',
            'data' => ProjectResource::collection(Project::latest()->get())->resolve()
        ]);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Project fetched successfully',
            'data' => new ProjectResource($project)
        ]);
    }
}
