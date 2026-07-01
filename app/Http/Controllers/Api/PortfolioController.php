<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Project;
use App\Models\Certificate;
use App\Models\Blog;
use App\Models\Message;


class PortfolioController extends Controller
{
    public function getProjects()
    {
        $projects = Project::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Projects fetched successfully',
            'data' => $projects
        ], 200);
    }

    public function getCertificates()
    {
        $certificates = Certificate::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Certificates fetched successfully',
            'data' => $certificates
        ], 200);
    }

    public function getBlogs()
    {
        $blogs = Blog::where('status', 'published')->latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Blogs fetched successfully',
            'data' => $blogs
        ], 200);
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        $message = Message::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        $n8nWebhookUrl = env('N8N_WEBHOOK_CONTACT_URL');

        $n8nResponse = null;
        try {
            $response = Http::timeout(5)->post($n8nWebhookUrl, [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'subject' => $validated['subject'],
                'message' => $validated['message'],
            ]);
            
            $n8nResponse = [
                'status' => $response->status(),
                'success' => $response->successful(),
            ];
        } catch (\Exception $e) {
            logger()->error('Failed to forward contact message to n8n: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'data' => $message,
            'n8n_response' => $n8nResponse
        ], 201);
    }
}
