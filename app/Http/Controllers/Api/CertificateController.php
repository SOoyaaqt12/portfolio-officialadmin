<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Http\Resources\CertificateResource;
use Illuminate\Http\JsonResponse;

class CertificateController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Certificates fetched successfully',
            'data' => CertificateResource::collection(Certificate::latest()->get())->resolve()
        ]);
    }

    public function show(Certificate $certificate): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Certificate fetched successfully',
            'data' => new CertificateResource($certificate)
        ]);
    }
}
