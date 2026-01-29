@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">User Management</h1>
            <p class="text-gray-600 mt-2">Manage admin users and their access</p>
        </div>
        <button onclick="openCreateModal()" class="gradient-bg text-white px-6 py-3 rounded-xl font-medium hover:opacity-90 transition shadow-lg shadow-purple-500/30 flex items-center">
            <i class="fas fa-plus mr-2"></i>Add New User
        </button>
    </div>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
    </div>
@endif

<!-- Users Table -->
<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Joined Date</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full gradient-bg flex items-center justify-center text-white font-semibold">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <p class="text-gray-800 font-medium">{{ $user->name }}</p>
                                @if($user->id === auth()->id())
                                    <span class="text-xs text-purple-600">You</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-gray-600">{{ $user->email }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-gray-600">{{ $user->created_at->format('M d, Y') }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                            <i class="fas fa-check-circle mr-1"></i>Active
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button onclick="openEditModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}')" class="text-blue-600 hover:text-blue-800 p-2 rounded-lg hover:bg-blue-50 transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="openPasswordModal({{ $user->id }}, '{{ $user->name }}')" class="text-yellow-600 hover:text-yellow-800 p-2 rounded-lg hover:bg-yellow-50 transition" title="Change Password">
                                <i class="fas fa-key"></i>
                            </button>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 p-2 rounded-lg hover:bg-red-50 transition" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Create User Modal -->
<div id="createUserModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50 modal" onclick="closeCreateModal()"></div>
    <div class="relative z-10 flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden animate-scale-in shadow-2xl">
            <div class="gradient-bg p-6 text-white relative">
                <button onclick="closeCreateModal()" class="absolute top-4 right-4 text-white/80 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
                <h3 class="text-xl font-bold"><i class="fas fa-user-plus mr-2"></i>Create New User</h3>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST" class="p-6">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user text-purple-500 mr-2"></i>Full Name
                        </label>
                        <input type="text" name="name" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100 transition" placeholder="Enter full name" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope text-purple-500 mr-2"></i>Email Address
                        </label>
                        <input type="email" name="email" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100 transition" placeholder="Enter email address" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock text-purple-500 mr-2"></i>Password
                        </label>
                        <input type="password" name="password" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100 transition" placeholder="Enter password (min 6 characters)" required minlength="6">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock text-purple-500 mr-2"></i>Confirm Password
                        </label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100 transition" placeholder="Confirm password" required>
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="closeCreateModal()" class="flex-1 px-4 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition font-medium">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-3 gradient-bg text-white rounded-xl hover:opacity-90 transition font-medium">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50 modal" onclick="closeEditModal()"></div>
    <div class="relative z-10 flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden animate-scale-in shadow-2xl">
            <div class="bg-blue-500 p-6 text-white relative">
                <button onclick="closeEditModal()" class="absolute top-4 right-4 text-white/80 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
                <h3 class="text-xl font-bold"><i class="fas fa-user-edit mr-2"></i>Edit User</h3>
                <p id="editUserName" class="text-white/80 text-sm mt-1"></p>
            </div>
            <form id="editUserForm" action="" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user text-blue-500 mr-2"></i>Full Name
                        </label>
                        <input type="text" name="name" id="editName" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope text-blue-500 mr-2"></i>Email Address
                        </label>
                        <input type="email" name="email" id="editEmail" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition" required>
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="closeEditModal()" class="flex-1 px-4 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition font-medium">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition font-medium">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Password Modal -->
<div id="passwordModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50 modal" onclick="closePasswordModal()"></div>
    <div class="relative z-10 flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden animate-scale-in shadow-2xl">
            <div class="bg-yellow-500 p-6 text-white relative">
                <button onclick="closePasswordModal()" class="absolute top-4 right-4 text-white/80 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
                <h3 class="text-xl font-bold"><i class="fas fa-key mr-2"></i>Change Password</h3>
                <p id="passwordUserName" class="text-white/80 text-sm mt-1"></p>
            </div>
            <form id="passwordForm" action="" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock text-yellow-500 mr-2"></i>New Password
                        </label>
                        <input type="password" name="password" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-yellow-500 focus:ring-2 focus:ring-yellow-100 transition" placeholder="Enter new password" required minlength="6">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock text-yellow-500 mr-2"></i>Confirm Password
                        </label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-yellow-500 focus:ring-2 focus:ring-yellow-100 transition" placeholder="Confirm new password" required>
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="closePasswordModal()" class="flex-1 px-4 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition font-medium">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition font-medium">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openCreateModal() {
        document.getElementById('createUserModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeCreateModal() {
        document.getElementById('createUserModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function openEditModal(id, name, email) {
        document.getElementById('editUserName').textContent = name;
        document.getElementById('editName').value = name;
        document.getElementById('editEmail').value = email;
        document.getElementById('editUserForm').action = '/admin/users/' + id;
        document.getElementById('editUserModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeEditModal() {
        document.getElementById('editUserModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function openPasswordModal(id, name) {
        document.getElementById('passwordUserName').textContent = name;
        document.getElementById('passwordForm').action = '/admin/users/' + id + '/password';
        document.getElementById('passwordModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closePasswordModal() {
        document.getElementById('passwordModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Close modals on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
            closePasswordModal();
        }
    });
</script>
@endsection
