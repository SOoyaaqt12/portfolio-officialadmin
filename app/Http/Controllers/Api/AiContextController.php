<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Certificate;
use App\Models\Blog;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\CertificateResource;
use App\Http\Resources\BlogResource;
use Illuminate\Http\JsonResponse;

class AiContextController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = Project::latest()->get();
        $certificates = Certificate::latest()->get();
        $blogs = Blog::where('status', 'published')->latest()->get();

        return response()->json([
            'projects' => ProjectResource::collection($projects)->resolve(),
            'certificates' => CertificateResource::collection($certificates)->resolve(),
            'blogs' => BlogResource::collection($blogs)->resolve(),
        ]);
    }
}
