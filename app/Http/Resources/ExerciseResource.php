<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExerciseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'target_muscles' => $this->target_muscles,
            'difficulty' => $this->difficulty,
            'measurement_type' => $this->measurement_type,
            'default_sets' => $this->default_sets,
            'default_reps' => $this->default_reps,
            'default_duration_sec' => $this->default_duration_sec,
            'default_rest_sec' => $this->default_rest_sec,
            'description' => $this->description,
            'video_url' => $this->video_url,
            'category' => new CategoryResource($this->whenLoaded('category')),
        ];
    }
}
