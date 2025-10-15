<?php

namespace App\Http\Controllers\API;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    /**
     * Display a listing of the projects.
     */
    public function index(): AnonymousResourceCollection
    {
        $projects = Project::where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
            
        return ProjectResource::collection($projects);
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project): ProjectResource
    {
        return new ProjectResource($project);
    }
}
