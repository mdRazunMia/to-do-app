@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-slate-900 to-blue-900 py-8">
    <div class="w-full max-w-2xl bg-white/90 rounded-xl shadow-lg p-2 sm:p-4 md:p-8">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-6 text-center tracking-tight">Add Todo</h1>
        @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <form action="{{ route('todos.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="title" class="block font-semibold mb-1 text-gray-700">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-900">
            </div>
            <div>
                <label for="description" class="block font-semibold mb-1 text-gray-700">Description</label>
                <textarea name="description" id="description" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-900">{{ old('description') }}</textarea>
            </div>
            <div class="flex justify-center space-x-3">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition">Create</button>
                <a href="{{ route('todos.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection