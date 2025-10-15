<?php

namespace App\Http\Controllers\API;

use App\Models\Skill;
use App\Http\Controllers\Controller;
use App\Http\Resources\SkillResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SkillController extends Controller
{
    /**
     * Display a listing of the skills.
     */
    public function index()
    {
        $skills = Skill::where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');
        
        // Transform grouped skills into the desired format
        $formattedSkills = $skills->map(function ($categorySkills, $category) {
            return [
                'category' => $category,
                'skills' => $categorySkills->map(function ($skill) {
                    return [
                        'id' => $skill->id,
                        'name' => $skill->name,
                        'proficiency' => $skill->proficiency,
                        'icon' => $skill->icon,
                        'color' => $skill->color,
                    ];
                })
            ];
        })->values();
            
        return response()->json([
            'data' => $formattedSkills
        ]);
    }
}
