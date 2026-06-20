@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-slate-900 to-blue-900 py-8">
    <div class="w-full max-w-2xl bg-white/90 rounded-xl shadow-lg p-2 sm:p-4 md:p-8">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-6 text-center tracking-tight">Todo Details</h1>
        <div class="space-y-4">
            <div>
                <span class="block font-semibold text-gray-700">Title</span>
                <p class="mt-1 text-gray-900">{{ $todo->title }}</p>
            </div>
            <div>
                <span class="block font-semibold text-gray-700">Description</span>
                <p class="mt-1 text-gray-900">{{ $todo->description ?? 'No description' }}</p>
            </div>
            <div>
                <span class="block font-semibold text-gray-700">Status</span>
                <span class="inline-block mt-1 px-2 py-1 rounded-full text-xs font-bold {{ $todo->completed ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                    {{ $todo->completed ? 'Completed' : 'Not Completed' }}
                </span>
            </div>
            <div>
                <span class="block font-semibold text-gray-700">Created</span>
                <p class="mt-1 text-gray-900">{{ $todo->created_at->format('F j, Y g:i A') }}</p>
            </div>
            <div>
                <span class="block font-semibold text-gray-700">Last Updated</span>
                <p class="mt-1 text-gray-900">{{ $todo->updated_at->format('F j, Y g:i A') }}</p>
            </div>
        </div>
        <div class="flex justify-center space-x-3 mt-8">
            <a href="{{ route('todos.edit', $todo) }}" class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-6 py-2 rounded-lg shadow transition">Edit</a>
            <a href="{{ route('todos.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition">Back</a>
        </div>
    </div>
</div>
@endsection
