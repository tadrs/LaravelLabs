@extends('layouts.app')
@section('title', 'All Posts')
@section('content')

<div class="p-8">
    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">All Posts</h1>
        <a href="/posts/create" class="bg-green-600 text-white px-4 py-2 rounded">Create New Post</a>
    </div>

    <table class="w-full border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                {{-- Image column header removed --}}
                <th class="border p-2">Title</th>
                <th class="border p-2">Posted By</th>
                <th class="border p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
            <tr class="text-center">

            {{-- Image display cell removed --}}
                <td class="border p-2">{{ $post->title }}</td>
                <td class="border p-2">{{ $post->user->name ?? 'Unknown' }}</td>
                <td class="border p-2 flex gap-2 justify-center">
                    <a href="/posts/{{ $post->id }}" class="bg-blue-500 text-white px-2 py-1 rounded">View</a>
                    <a href="/posts/{{ $post->id }}/edit" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                    <form action="/posts/{{ $post->id }}" method="POST">
                        @csrf 
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-2 py-1 rounded">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="mt-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection