@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-slate-900 to-blue-900 py-8">
    <div class="w-full max-w-2xl bg-white/90 rounded-xl shadow-lg p-2 sm:p-4 md:p-8">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-6 text-center tracking-tight">Edit Todo</h1>
        @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <form action="{{ route('todos.update', $todo) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label for="title" class="block font-semibold mb-1 text-gray-700">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $todo->title) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-900" required>
            </div>
            <div>
                <label for="description" class="block font-semibold mb-1 text-gray-700">Description</label>
                <textarea name="description" id="description" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-900">{{ old('description', $todo->description) }}</textarea>
            </div>
            <div class="flex items-center mb-3">
                <input class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" type="checkbox" name="completed" id="completed" {{ $todo->completed ? 'checked' : '' }}>
                <label class="ml-2 block text-sm text-gray-700" for="completed">Completed</label>
            </div>
            <div class="flex justify-center space-x-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition">Update</button>
                <a href="{{ route('todos.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection