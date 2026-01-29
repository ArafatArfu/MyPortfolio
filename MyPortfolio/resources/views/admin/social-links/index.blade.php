@extends('layouts.admin')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Social Links Management</h1>
        <p class="text-gray-600 mt-2">Manage your social media links</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-md p-6 mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Add New Social Link</h2>
    <form action="{{ route('admin.social-links.store') }}" method="POST" class="flex gap-4 items-end">
        @csrf
        <div class="flex-1">
            <label class="block text-gray-700 font-medium mb-2">Platform</label>
            <input type="text" name="platform" required placeholder="e.g., GitHub" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
        <div class="flex-1">
            <label class="block text-gray-700 font-medium mb-2">URL</label>
            <input type="url" name="url" required placeholder="https://..." 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
        <div class="w-32">
            <label class="block text-gray-700 font-medium mb-2">Icon Class</label>
            <input type="text" name="icon" placeholder="fab fa-github" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
        <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg hover:opacity-90 transition">
            <i class="fas fa-plus mr-2"></i>Add
        </button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-md p-6">
    <table class="w-full">
        <thead>
            <tr class="text-left text-gray-500 text-sm border-b">
                <th class="pb-3">Platform</th>
                <th class="pb-3">URL</th>
                <th class="pb-3">Icon</th>
                <th class="pb-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($socialLinks as $link)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 font-medium">{{ $link->platform }}</td>
                <td class="py-3 text-gray-600 truncate max-w-xs">{{ $link->url }}</td>
                <td class="py-3"><i class="{{ $link->icon }} text-xl"></i></td>
                <td class="py-3 text-right">
                    <form action="{{ route('admin.social-links.destroy', $link) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
