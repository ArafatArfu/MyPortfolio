@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Contact Messages</h1>
    <p class="text-gray-600 mt-2">Manage messages from your portfolio</p>
</div>

<div class="bg-white rounded-xl shadow-md p-6">
    @if($messages->count() > 0)
        <div class="space-y-4">
            @foreach($messages as $message)
            <div class="border rounded-xl p-4 {{ $message->status === 'unread' ? 'bg-purple-50 border-purple-200' : 'hover:bg-gray-50' }}">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h3 class="font-bold text-gray-800">{{ $message->name }}</h3>
                        <p class="text-gray-600 text-sm">{{ $message->email }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full 
                        @if($message->status === 'unread') bg-yellow-100 text-yellow-700
                        @elseif($message->status === 'read') bg-blue-100 text-blue-700
                        @elseif($message->status === 'replied') bg-green-100 text-green-700
                        @else bg-gray-100 text-gray-700 @endif">
                        {{ ucfirst($message->status) }}
                    </span>
                </div>
                <p class="text-gray-700 mb-3">{{ $message->message }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 text-sm">{{ $message->created_at->format('M d, Y h:i A') }}</span>
                    <form action="{{ route('admin.messages.update', $message) }}" method="POST" class="flex gap-2">
                        @csrf
                        @method('PUT')
                        <select name="status" class="px-3 py-1 border border-gray-300 rounded-lg text-sm">
                            <option value="unread" {{ $message->status === 'unread' ? 'selected' : '' }}>Unread</option>
                            <option value="read" {{ $message->status === 'read' ? 'selected' : '' }}>Read</option>
                            <option value="replied" {{ $message->status === 'replied' ? 'selected' : '' }}>Replied</option>
                            <option value="archived" {{ $message->status === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                        <button type="submit" class="text-purple-600 hover:text-purple-800 text-sm">Update</button>
                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm" onclick="return confirm('Delete this message?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500 text-center py-8">No messages yet</p>
    @endif
</div>
@endsection
