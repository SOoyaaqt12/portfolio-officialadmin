<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'featured_image' => $this->featured_image,
            'status' => $this->status,
            'created_at' => $this->created_at,
        ];
    }

    public function with(Request $request): array
    {
        return [
            'success' => true,
            'message' => 'Blog(s) fetched successfully',
        ];
    }
}
