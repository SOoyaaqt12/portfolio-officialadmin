<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Http\Resources\BlogResource;
use Illuminate\Http\JsonResponse;

class BlogController extends Controller
{
    public function index(): JsonResponse
    {
        $blogs = Blog::where('status', 'published')->latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Blogs fetched successfully',
            'data' => BlogResource::collection($blogs)->resolve()
        ]);
    }

    public function show(Blog $blog): JsonResponse
    {
        // Only allow showing published blogs for public API
        abort_if($blog->status !== 'published', 404);
        return response()->json([
            'success' => true,
            'message' => 'Blog fetched successfully',
            'data' => new BlogResource($blog)
        ]);
    }
}
