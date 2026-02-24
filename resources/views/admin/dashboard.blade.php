@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-bold">Project Permissions</h2>
    <div class="space-x-2">
        <button class="px-4 py-2 border rounded-lg text-sm font-medium">Manage Roles</button>
        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium">+ Invite User</button>
    </div>
</div>

<div class="grid grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-5 rounded-2xl border shadow-sm">
        <p class="text-gray-400 text-xs">Total Users</p>
        <h3 class="text-2xl font-bold mt-1">{{ $stats['total'] }}</h3>
    </div>
    </div>

<div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b text-gray-400 text-[10px] uppercase font-bold">
            <tr>
                <th class="px-6 py-4">User</th>
                <th class="px-6 py-4">Department</th>
                <th class="px-6 py-4">Role</th>
                <th class="px-6 py-4">Status</th>
            </tr>
        </thead>
        <tbody class="text-sm">
            @foreach($users as $user)
            <tr class="border-b last:border-0">
                <td class="px-6 py-4 flex items-center space-x-3">
                    <div class="w-8 h-8 bg-gray-200 rounded-full overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name={{ $user->name }}">
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">{{ $user->name }}</p>
                        <p class="text-xs text-gray-500">{{ $user->email }}</p>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-500">{{ $user->department }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold rounded uppercase">
                        {{ $user->getRoleNames()->first() }}
                    </span>
                </td>
                <td class="px-6 py-4 flex items-center">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span> Active
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection