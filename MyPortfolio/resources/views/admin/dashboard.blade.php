@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600 mt-2">Welcome to your portfolio admin panel</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 gradient-bg rounded-lg flex items-center justify-center text-white mr-4">
                <i class="fas fa-project-diagram text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Projects</p>
                <p class="text-2xl font-bold text-gray-800">@php try { echo \App\Models\Project::count(); } catch (\Exception $e) { echo '0'; } @endphp</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center text-white mr-4">
                <i class="fas fa-envelope text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Unread Messages</p>
                <p class="text-2xl font-bold text-gray-800">@php try { echo \App\Models\ContactMessage::unread()->count(); } catch (\Exception $e) { echo '0'; } @endphp</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center text-white mr-4">
                <i class="fas fa-code text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Skills</p>
                <p class="text-2xl font-bold text-gray-800">@php try { echo \App\Models\Skill::count(); } catch (\Exception $e) { echo '0'; } @endphp</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center text-white mr-4">
                <i class="fas fa-graduation-cap text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Education</p>
                <p class="text-2xl font-bold text-gray-800">@php try { echo \App\Models\Education::count(); } catch (\Exception $e) { echo '0'; } @endphp</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Messages -->
<div class="bg-white rounded-xl shadow-md p-6 mb-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Recent Messages</h2>
        <a href="{{ route('admin.messages') }}" class="text-purple-600 hover:text-purple-800">View All</a>
    </div>
    @php
        try {
            $recentMessages = \App\Models\ContactMessage::latest()->take(5)->get();
        } catch (\Exception $e) {
            $recentMessages = [];
        }
    @endphp
    @if(count($recentMessages) > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-gray-500 text-sm border-b">
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Email</th>
                        <th class="pb-3">Message</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentMessages as $message)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3">{{ $message->name }}</td>
                            <td class="py-3 text-gray-600">{{ $message->email }}</td>
                            <td class="py-3 text-gray-600 truncate max-w-xs">{{ $message->message }}</td>
                            <td class="py-3">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    @if($message->status === 'unread') bg-yellow-100 text-yellow-700
                                    @elseif($message->status === 'read') bg-blue-100 text-blue-700
                                    @elseif($message->status === 'replied') bg-green-100 text-green-700
                                    @else bg-gray-100 text-gray-700 @endif">
                                    {{ ucfirst($message->status) }}
                                </span>
                            </td>
                            <td class="py-3 text-gray-500 text-sm">{{ $message->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-500 text-center py-8">No messages yet</p>
    @endif
</div>

<!-- Quick Links -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <a href="{{ route('admin.projects.index') }}" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
        <div class="flex items-center">
            <div class="w-12 h-12 gradient-bg rounded-lg flex items-center justify-center text-white mr-4">
                <i class="fas fa-plus text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Add New Project</h3>
                <p class="text-gray-500 text-sm">Showcase your work</p>
            </div>
        </div>
    </a>
    <a href="{{ route('admin.profile') }}" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center text-white mr-4">
                <i class="fas fa-user-edit text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Edit Profile</h3>
                <p class="text-gray-500 text-sm">Update your information</p>
            </div>
        </div>
    </a>
    <a href="{{ route('admin.skills.index') }}" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center text-white mr-4">
                <i class="fas fa-chart-bar text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Manage Skills</h3>
                <p class="text-gray-500 text-sm">Update your skills</p>
            </div>
        </div>
    </a>
    <a href="{{ route('admin.social-links.index') }}" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-pink-500 rounded-lg flex items-center justify-center text-white mr-4">
                <i class="fab fa-share-alt text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Social Links</h3>
                <p class="text-gray-500 text-sm">Manage social media</p>
            </div>
        </div>
    </a>
</div>
@endsection
