<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicProjectController extends Controller
{
    /**
     * Show the case study of a specific project.
     */
    public function show(string $slug): View
    {
        $project = Project::where('slug', $slug)->with(['images', 'nearbyPlaces'])->firstOrFail();

        // Fetch related projects (excluding current) to display in the bottom section
        $relatedProjects = Project::where('id', '!=', $project->id)
            ->latest()
            ->take(3)
            ->get();

        $imagePath = str_starts_with($project->image, 'http')
            ? $project->image
            : (file_exists(public_path('assets/'.$project->image))
                ? asset('assets/'.$project->image)
                : (str_starts_with($project->image, 'projects/')
                    ? asset('storage/'.$project->image)
                    : asset('storage/projects/'.$project->image)));

        $allMediaItems = [
            [
                'type' => 'image',
                'src' => $imagePath,
                'embedUrl' => null,
                'thumb' => $imagePath,
                'alt' => $project->title.($project->location ? ' in '.$project->location : ''),
            ],
        ];

        foreach ($project->images as $img) {
            $isR2Video = ($img->type === 'video' && $img->storage_disk === 'r2');
            $isYoutubeVideo = ($img->type === 'video' && $img->storage_disk !== 'r2');
            $allMediaItems[] = [
                'type' => $img->type ?? 'image',
                'src' => $isR2Video ? $img->video_stream_url : ($isYoutubeVideo ? $img->embed_url : $img->public_url),
                'embedUrl' => $isYoutubeVideo ? $img->embed_url : null,
                'videoUrl' => $isR2Video ? $img->video_stream_url : null,
                'storageDisk' => $img->storage_disk ?? 'public',
                'thumb' => ($img->type === 'video') ? ($img->thumbnail_url ?: $imagePath) : ($img->public_url ?: $imagePath),
                'alt' => $img->alt_text ?: $project->title,
            ];
        }

        return view('public.projects.show', compact('project', 'relatedProjects', 'allMediaItems'));
    }

    /**
     * Display a listing of all projects with filters.
     */
    public function index(Request $request): View
    {
        $query = Project::query();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('province')) {
            $query->where('location', 'like', '%'.$request->province.'%');
        }

        $projects = $query->latest()->paginate(9)->withQueryString();

        $categories = Category::all();

        // Extract distinct locations/provinces to build a dropdown.
        // Note: Assumes location field holds values like "Bali", "Jakarta"
        $provinces = Project::select('location')->distinct()->whereNotNull('location')->pluck('location');

        return view('public.projects.index', compact('projects', 'categories', 'provinces'));
    }
}
