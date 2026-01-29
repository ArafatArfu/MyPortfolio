@extends('layouts.admin')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Skills Management</h1>
        <p class="text-gray-600 mt-2">Manage your technical skills and tools</p>
    </div>
</div>

<!-- Add Skill Form -->
<div class="bg-white rounded-xl shadow-md p-6 mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Add New Skill</h2>
    <form action="{{ route('admin.skills.store') }}" method="POST" class="flex gap-4 items-end">
        @csrf
        <div class="flex-1">
            <label class="block text-gray-700 font-medium mb-2">Skill Name</label>
            <input type="text" name="name" required placeholder="e.g., PHP" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
        <div class="w-32">
            <label class="block text-gray-700 font-medium mb-2">Percentage</label>
            <input type="number" name="percentage" required min="0" max="100" placeholder="85" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
        <div class="w-32">
            <label class="block text-gray-700 font-medium mb-2">Type</label>
            <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <option value="technical">Technical</option>
                <option value="tool">Tool</option>
            </select>
        </div>
        <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg hover:opacity-90 transition">
            <i class="fas fa-plus mr-2"></i>Add
        </button>
    </form>
</div>

<!-- Skills List -->
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left text-gray-500 text-sm border-b">
                    <th class="pb-3">Skill</th>
                    <th class="pb-3">Type</th>
                    <th class="pb-3">Progress</th>
                    <th class="pb-3">Percentage</th>
                    <th class="pb-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($skills as $skill)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-3 font-medium">{{ $skill->name }}</td>
                    <td class="py-3">
                        <span class="px-2 py-1 text-xs rounded-full {{ $skill->type === 'technical' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($skill->type) }}
                        </span>
                    </td>
                    <td class="py-3 w-48">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="gradient-bg h-2 rounded-full" style="width: {{ $skill->percentage }}%"></div>
                        </div>
                    </td>
                    <td class="py-3">{{ $skill->percentage }}%</td>
                    <td class="py-3 text-right">
                        <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" class="inline">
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
</div>
@endsection
