<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::ordered()->with('images')->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'github_url' => 'nullable|string|max:255',
            'project_url' => 'nullable|string|max:255',
            'technologies' => 'nullable|string', // Changed from array to string since form sends comma-separated
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        // Convert comma-separated technologies to array for JSON storage
        if (isset($validated['technologies']) && is_string($validated['technologies'])) {
            $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
        }

        $project = Project::create($validated);

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $image) {
                $path = $image->store('projects/gallery', 'public');
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $path,
                    'sort_order' => $index,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Project added successfully!');
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'github_url' => 'nullable|string|max:255',
            'project_url' => 'nullable|string|max:255',
            'technologies' => 'nullable|string', // Changed from array to string since form sends comma-separated
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        // Convert comma-separated technologies to array for JSON storage
        if (isset($validated['technologies']) && is_string($validated['technologies'])) {
            $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
        }

        $project->update($validated);

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $image) {
                $path = $image->store('projects/gallery', 'public');
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $path,
                    'sort_order' => $project->images()->max('sort_order') + $index + 1,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        // Delete associated images from storage
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        $project->delete();
        return redirect()->back()->with('success', 'Project deleted successfully!');
    }

    /**
     * Add gallery image to a project.
     */
    public function addGalleryImage(Request $request, Project $project)
    {
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);

        $path = $request->file('image')->store('projects/gallery', 'public');

        $image = ProjectImage::create([
            'project_id' => $project->id,
            'image_path' => $path,
            'sort_order' => $project->images()->max('sort_order') + 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Image added to gallery!',
            'image' => [
                'id' => $image->id,
                'image_path' => Storage::url($image->image_path),
                'is_primary' => $image->is_primary,
            ]
        ]);
    }

    /**
     * Delete a gallery image.
     */
    public function deleteGalleryImage(ProjectImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return redirect()->back()->with('success', 'Image deleted successfully!');
    }

    /**
     * Set primary image.
     */
    public function setPrimaryImage(ProjectImage $image)
    {
        $project = $image->project;
        
        // Remove primary flag from all images
        $project->images()->update(['is_primary' => false]);
        
        // Set this image as primary
        $image->update(['is_primary' => true]);
        
        return redirect()->back()->with('success', 'Primary image updated!');
    }
}
