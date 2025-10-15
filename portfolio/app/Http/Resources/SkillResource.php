<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class SkillResource extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($skills, $category) {
            return [
                'category' => $category,
                'skills' => $skills->map(function ($skill) {
                    return [
                        'id' => $skill->id,
                        'name' => $skill->name,
                        'proficiency' => $skill->proficiency,
                        'icon' => $skill->icon,
                        'color' => $skill->color,
                    ];
                })
            ];
        })->values()->all();
    }
}
