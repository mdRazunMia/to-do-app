@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-slate-900 to-blue-900 py-8">
    <div class="w-full max-w-5xl bg-white/90 rounded-xl shadow-lg p-2 sm:p-4 md:p-8">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-6 text-center tracking-tight">Todo List</h1>
        @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-2 rounded mb-6 text-center font-medium">{{ session('success') }}</div>
        @endif
        <div class="flex justify-center mb-6">
            <a href="{{ route('todos.create') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 sm:px-6 py-2 rounded-lg shadow transition text-sm sm:text-base">Add Todo</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow text-xs sm:text-sm md:text-base">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="py-2 sm:py-3 px-2 sm:px-4 border-b text-left text-gray-700 font-semibold">Title</th>
                        <th class="py-2 sm:py-3 px-2 sm:px-4 border-b text-left text-gray-700 font-semibold">Description</th>
                        <th class="py-2 sm:py-3 px-2 sm:px-4 border-b text-center text-gray-700 font-semibold">Completed</th>
                        <th class="py-2 sm:py-3 px-2 sm:px-4 border-b text-center text-gray-700 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($todos as $todo)
                    <tr class="border-b hover:bg-blue-50 transition">
                        <td class="py-2 sm:py-2 px-2 sm:px-4">{{ $todo->title }}</td>
                        <td class="py-2 sm:py-2 px-2 sm:px-4">{{ $todo->description }}</td>
                        <td class="py-2 sm:py-2 px-2 sm:px-4 text-center">
                            <span class="inline-block px-2 py-1 rounded-full text-xs font-bold {{ $todo->completed ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                {{ $todo->completed ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td class="py-2 sm:py-2 px-2 sm:px-4 text-center space-x-1 sm:space-x-2">
                            <a href="{{ route('todos.show', $todo) }}" class="inline-block bg-blue-400 hover:bg-blue-500 text-white font-semibold px-3 sm:px-4 py-1 rounded-lg shadow transition text-xs sm:text-sm">View</a>
                            <a href="{{ route('todos.edit', $todo) }}" class="inline-block bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-3 sm:px-4 py-1 rounded-lg shadow transition text-xs sm:text-sm">Edit</a>
                            <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-3 sm:px-4 py-1 rounded-lg shadow transition text-xs sm:text-sm" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection