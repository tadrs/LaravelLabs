@extends('layouts.app')
@section('title', 'Edit Post')
@section('content')

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<div class="py-10">
    <form action="/posts/{{ $post->id }}" method="POST" class="mx-auto max-w-md space-y-4 rounded-lg border border-gray-300 bg-gray-100 p-6 shadow-sm">
        @csrf
        @method('PUT')

        <h2 class="text-center text-xl font-bold text-gray-800">Edit Post</h2>

        <div>
            <label class="block text-sm font-medium text-gray-900" for="title">Title</label>
            <input 
                class="mt-1 w-full rounded-lg border-gray-300 p-2.5 focus:border-indigo-500 focus:outline-none border" 
                name="title" 
                value="{{ old('title', $post->title) }}" 
                id="title" 
                type="text" 
                placeholder="Post title"
            >
            @error('title')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-900" for="content">Content</label>
            <textarea 
                class="mt-1 w-full resize-none rounded-lg border-gray-300 p-2.5 focus:border-indigo-500 focus:outline-none border" 
                name="content" 
                id="content" 
                rows="4" 
                placeholder="Post content"
            >{{ old('content', $post->content) }}</textarea>
            @error('content')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button 
            class="block w-full rounded-lg border border-indigo-600 bg-indigo-600 px-12 py-3 text-sm font-medium text-white transition-all hover:bg-white hover:text-indigo-600 active:scale-95" 
            type="submit"
        >
            Update Post
        </button>
        
        <div class="text-center">
            <a href="/posts" class="text-sm text-gray-500 hover:underline">Cancel</a>
        </div>
    </form>
</div>