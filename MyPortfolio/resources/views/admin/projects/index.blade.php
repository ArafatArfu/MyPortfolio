@extends('layouts.admin')

@section('title', 'Projects Management')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Projects Management</h1>
        <p class="text-gray-600 mt-2">Manage your portfolio projects with gallery images</p>
    </div>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
@endif

<!-- Add Project Form -->
<div class="bg-white rounded-xl shadow-md p-6 mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Add New Project</h2>
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Project Title *</label>
                <input type="text" name="title" required placeholder="Project Name" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">GitHub URL</label>
                <input type="url" name="github_url" placeholder="https://github.com/..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Live URL</label>
                <input type="url" name="project_url" placeholder="https://..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Featured</label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_featured" value="1" class="form-checkbox h-5 w-5 text-purple-600">
                    <span class="ml-2">Mark as featured project</span>
                </label>
            </div>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Description</label>
            <textarea name="description" rows="3" placeholder="Project description..." 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Technologies (comma separated)</label>
            <input type="text" name="technologies" placeholder="Laravel, MySQL, Bootstrap" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Gallery Images (select multiple)</label>
            <input type="file" name="gallery_images[]" multiple accept="image/*" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            <p class="text-sm text-gray-500 mt-1">Upload multiple images for project slideshow gallery</p>
        </div>
        <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg hover:opacity-90 transition">
            <i class="fas fa-plus mr-2"></i>Add Project
        </button>
    </form>
</div>

<!-- Projects List -->
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left text-gray-500 text-sm border-b">
                    <th class="pb-3">Project</th>
                    <th class="pb-3">Gallery</th>
                    <th class="pb-3">Links</th>
                    <th class="pb-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $project)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-4">
                        <div class="font-medium text-gray-800">{{ $project->title }}</div>
                        @if($project->technologies_array)
                            <div class="mt-1">
                                @foreach($project->technologies_array as $tech)
                                    <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs rounded mr-1">{{ $tech }}</span>
                                @endforeach
                            </div>
                        @endif
                        @if($project->is_featured)
                            <span class="inline-block mt-1 px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded">
                                <i class="fas fa-star mr-1"></i>Featured
                            </span>
                        @endif
                    </td>
                    <td class="py-4">
                        <div class="flex flex-wrap gap-2">
                            @forelse($project->images as $image)
                                <div class="relative group">
                                    <img src="{{ Storage::url($image->image_path) }}" alt="Project image" 
                                        class="w-16 h-16 object-cover rounded-lg border-2 {{ $image->is_primary ? 'border-yellow-400' : 'border-gray-200' }}">
                                    @if($image->is_primary)
                                        <span class="absolute -top-1 -right-1 bg-yellow-400 text-white text-xs px-1 rounded">
                                            <i class="fas fa-star"></i>
                                        </span>
                                    @endif
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 rounded-lg flex items-center justify-center gap-1 transition">
                                        @if(!$image->is_primary)
                                            <form action="{{ route('admin.gallery-images.primary', $image) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="text-yellow-400 hover:text-yellow-300" title="Set as primary">
                                                    <i class="fas fa-star"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.gallery-images.destroy', $image) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300" title="Delete" onclick="return confirm('Delete this image?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <span class="text-gray-400 text-sm">No images</span>
                            @endforelse
                            
                            <!-- Add Image Button -->
                            <label class="w-16 h-16 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center cursor-pointer hover:border-purple-400 hover:bg-purple-50 transition group">
                                <i class="fas fa-plus text-gray-400 group-hover:text-purple-500"></i>
                                <input type="file" class="hidden" accept="image/*" 
                                    onchange="uploadImage(this, {{ $project->id }})">
                            </label>
                        </div>
                    </td>
                    <td class="py-4">
                        @if($project->github_url)
                            <a href="{{ $project->github_url }}" target="_blank" class="text-gray-600 hover:text-purple-600 mr-3">
                                <i class="fab fa-github"></i> GitHub
                            </a>
                        @endif
                        @if($project->project_url)
                            <a href="{{ $project->project_url }}" target="_blank" class="text-gray-600 hover:text-purple-600">
                                <i class="fas fa-external-link-alt"></i> Live
                            </a>
                        @endif
                    </td>
                    <td class="py-4 text-right">
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 transition" onclick="return confirm('Are you sure? This will also delete all gallery images.')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
function uploadImage(input, projectId) {
    if (input.files && input.files[0]) {
        var formData = new FormData();
        formData.append('image', input.files[0]);
        formData.append('_token', '{{ csrf_token() }}');
        
        fetch('/admin/projects/' + projectId + '/gallery', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error uploading image');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error uploading image');
        });
    }
}
</script>
@endsection
