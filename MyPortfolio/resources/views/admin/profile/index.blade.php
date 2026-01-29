@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Profile Management</h1>
    <p class="text-gray-600 mt-2">Update your personal information</p>
</div>

<form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-md p-6" id="profileForm">
    @csrf
    @method('PUT')
    
    <!-- Profile Image Upload with Preview -->
    <div class="mb-6">
        <label class="block text-gray-700 font-medium mb-2">Profile Image</label>
        <div class="flex items-center gap-6">
            <div class="w-32 h-32 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center relative group">
                @if($profile && $profile->profile_image)
                    <img id="imagePreview" src="{{ $profile->profile_image }}" alt="Profile" class="w-full h-full object-cover">
                @else
                    <img id="imagePreview" src="" alt="Preview" class="w-full h-full object-cover hidden">
                    <div id="imagePlaceholder" class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-400 text-4xl"></i>
                    </div>
                @endif
            </div>
            <div class="flex-1">
                <input type="file" name="profile_image_file" accept="image/*" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                    onchange="previewImage(event, 'imagePreview', 'imagePlaceholder')">
                <p class="text-sm text-gray-500 mt-1">Upload a new profile image (max 2MB, jpeg, png, jpg, gif, webp)</p>
                @if($profile && $profile->profile_image)
                    <p class="text-sm text-gray-500 mt-1">Current: {{ basename($profile->profile_image) }}</p>
                @endif
            </div>
        </div>
    </div>
    
    <!-- CV Upload with Preview -->
    <div class="mb-6">
        <label class="block text-gray-700 font-medium mb-2">CV / Resume</label>
        <div class="flex items-center gap-6">
            <div class="w-16 h-16 rounded-lg bg-gray-200 flex items-center justify-center">
                <i class="fas fa-file-pdf text-3xl text-red-500"></i>
            </div>
            <div class="flex-1">
                <input type="file" name="cv_file" accept=".pdf,.doc,.docx"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Upload your CV/Resume (max 5MB, pdf, doc, docx)</p>
                @if($profile && $profile->cv_file)
                    <p class="text-sm text-green-600 mt-1">
                        <i class="fas fa-check-circle mr-1"></i>CV uploaded: {{ basename($profile->cv_file) }}
                    </p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <label class="block text-gray-700 font-medium mb-2">Full Name</label>
            <input type="text" name="name" value="{{ old('name', $profile->name ?? '') }}" required 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
        <div>
            <label class="block text-gray-700 font-medium mb-2">Professional Title</label>
            <input type="text" name="title" value="{{ old('title', $profile->title ?? '') }}" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="e.g. PHP Laravel Developer">
        </div>
        <div>
            <label class="block text-gray-700 font-medium mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $profile->email ?? '') }}" required 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
        <div>
            <label class="block text-gray-700 font-medium mb-2">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $profile->phone ?? '') }}" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
        <div>
            <label class="block text-gray-700 font-medium mb-2">Location</label>
            <input type="text" name="location" value="{{ old('location', $profile->location ?? '') }}" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="e.g. Dhaka, Bangladesh">
        </div>
    </div>

    <div class="mb-6">
        <label class="block text-gray-700 font-medium mb-2">Bio / About Me</label>
        <textarea name="bio" rows="4" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
            placeholder="Write a brief description about yourself...">{{ old('bio', $profile->bio ?? '') }}</textarea>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg hover:opacity-90 transition">
            <i class="fas fa-save mr-2"></i>Save Profile
        </button>
    </div>
</form>

<script>
    function previewImage(event, previewId, placeholderId) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById(previewId);
                const placeholder = document.getElementById(placeholderId);
                if (preview && placeholder) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
