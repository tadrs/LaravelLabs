@extends('layouts.app')
@section('title', 'Post Details')
@section('content')

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<div class="max-w-4xl mx-auto mt-10 space-y-6 pb-20">
    <div class="border rounded-lg p-6 bg-white shadow-sm">
        <h2 class="text-xl font-bold border-b pb-2 mb-4 text-indigo-600">Post Info</h2>
        <p class="mb-2"><strong>Title:</strong> {{ $post->title }}</p>
        <p><strong>Description:</strong> {{ $post->content }}</p>
        @if($post->image)
            <div class="mt-4 w-96">
                <img src="{{ asset('storage/' . $post->image) }}"  alt="Post Image" class="w-full h-64 object-cover rounded-lg">
            </div>
        @endif
    </div>

    <div class="border rounded-lg p-6 bg-white shadow-sm">
        <h2 class="text-xl font-bold border-b pb-2 mb-4 text-indigo-600">Post Creator Info</h2>
        <p><strong>Name:</strong> {{ $post->user->name ?? 'N/A' }}</p>
        <p><strong>Email:</strong> {{ $post->user->email ?? 'N/A' }}</p>
        <p><strong>Created At:</strong> {{ $post->created_at->format('l jS \of F Y h:i:s A') }}</p>
    </div>

    <div class="border rounded-lg p-6 bg-gray-50 shadow-sm">
        <h2 class="text-xl font-bold mb-4">Comments ({{ $post->comments->count() }})</h2>
        
        <ul class="space-y-3 mb-6">
            @forelse($post->comments as $comment)
                <li class="p-4 bg-white border rounded shadow-sm flex justify-between items-center group">
                    <p class="text-gray-700">{{ $comment->content }}</p>
                    
                    <form action="/comments/{{ $comment->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-600 opacity-0 group-hover:opacity-100 transition-opacity text-sm">
                            Delete
                        </button>
                    </form>
                </li>
            @empty
                <p class="text-gray-500 italic">No comments yet. Be the first to comment!</p>
            @endforelse
        </ul>

        


        <form action="/posts/{{ $post->id }}/comments" method="POST" class="flex gap-2">
            @csrf
            <input 
                type="text" 
                name="content" 
                placeholder="Add a comment..." 
                class="flex-1 border p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none bg-white"
                required
            >
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition-colors font-medium">
                Post
            </button>
        </form>
    </div>

    <div class="text-center">
        <a href="/posts" class="text-indigo-600 hover:underline">← Back to all posts</a>
    </div>
</div>