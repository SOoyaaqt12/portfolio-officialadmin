<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'tech_stack' => $this->tech_stack,
            'image_path' => $this->image_path,
            'github_link' => $this->github_link,
            'demo_link' => $this->demo_link,
        ];
    }

    public function with(Request $request): array
    {
        return [
            'success' => true,
            'message' => 'Project(s) fetched successfully',
        ];
    }
}
