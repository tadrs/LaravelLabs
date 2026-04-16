@extends('layouts.app')
@section('title', 'Create Comment')
@section('content')

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md space-y-4 rounded-xl border border-gray-200 bg-white p-8 shadow-lg">
        <h2 class="text-2xl font-bold text-gray-900 text-center">Create New Comment</h2>
        
        <form action="/comments/store-general" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="comment">Your Comment</label>
                <textarea 
                    name="content" 
                    class="w-full resize-none rounded-lg border border-gray-300 p-3 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none" 
                    id="comment" 
                    rows="4" 
                    placeholder="Write what's on your mind..."
                    required
                >{{ old('content') }}</textarea>
                @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="post">Target Post</label>
                <select 
                    class="w-full rounded-lg border border-gray-300 p-3 focus:border-indigo-500 focus:outline-none bg-white" 
                    id="post" 
                    name="post_id"
                >
                    @foreach ($posts as $post)
                        <option value="{{ $post->id }}">{{ $post->title }}</option>
                    @endforeach
                </select>
            </div>

            <button class="w-full rounded-lg bg-indigo-600 px-6 py-3 text-white font-bold hover:bg-indigo-700 transition-all active:scale-95" type="submit">
                Submit Comment
            </button>
        </form>
    </div>
</div>