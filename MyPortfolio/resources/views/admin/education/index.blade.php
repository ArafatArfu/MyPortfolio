@extends('layouts.admin')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Education Management</h1>
        <p class="text-gray-600 mt-2">Manage your educational background</p>
    </div>
</div>

<!-- Add Education Form -->
<div class="bg-white rounded-xl shadow-md p-6 mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Add New Education</h2>
    <form action="{{ route('admin.education.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Institution</label>
                <input type="text" name="institution" required placeholder="University Name" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Degree</label>
                <input type="text" name="degree" required placeholder="Bachelor of Science" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Field of Study</label>
                <input type="text" name="field" placeholder="Computer Science" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Start Date</label>
                <input type="date" name="start_date" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
        </div>
        <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg hover:opacity-90 transition">
            <i class="fas fa-plus mr-2"></i>Add Education
        </button>
    </form>
</div>

<!-- Education List -->
<div class="bg-white rounded-xl shadow-md p-6">
    <table class="w-full">
        <thead>
            <tr class="text-left text-gray-500 text-sm border-b">
                <th class="pb-3">Institution</th>
                <th class="pb-3">Degree</th>
                <th class="pb-3">Period</th>
                <th class="pb-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($educations as $education)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 font-medium">{{ $education->institution }}</td>
                <td class="py-3 text-gray-600">{{ $education->degree }}</td>
                <td class="py-3 text-gray-600">{{ $education->start_date->format('M Y') }} - {{ $education->is_current ? 'Present' : 'N/A' }}</td>
                <td class="py-3 text-right">
                    <form action="{{ route('admin.education.destroy', $education) }}" method="POST" class="inline">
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
