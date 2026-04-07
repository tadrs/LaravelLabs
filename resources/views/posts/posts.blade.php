<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<div class="p-8">
    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">All Posts</h1>
        <a href="/posts/create" class="bg-green-600 text-white px-4 py-2 rounded">Create New Post</a>
    </div>

    <table class="w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border p-2">Title</th>
                <th class="border p-2">Posted By</th>
                <th class="border p-2">Created At</th>
                <th class="border p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
            <tr>
                <td class="border p-2">{{ $post->title }}</td>
                <td class="border p-2">{{ $post->user->name ?? 'Unknown' }}</td>
                <td class="border p-2">{{ $post->created_at->format('l jS \of F Y h:i:s A') }}</td>
                <td class="border p-2 flex gap-2">
                    <a href="/posts/{{ $post->id }}" class="bg-blue-500 text-white px-2 py-1 rounded">View</a>
                    <a href="/posts/{{ $post->id }}/edit" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                    <form action="/posts/{{ $post->id }}" method="POST" onsubmit="return confirm('Are you sure?')">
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

    @if($deletedPosts->count() > 0)
        <h2 class="text-xl font-bold mt-10 mb-4 text-red-600">Restore Deleted Posts</h2>
        <ul class="space-y-2">
            @foreach($deletedPosts as $deleted)
                <li class="flex justify-between border p-2 rounded bg-red-50">
                    <span>{{ $deleted->title }}</span>
                    <form action="/posts/{{ $deleted->id }}/restore" method="POST">
                        @csrf
                        <button class="text-blue-600 underline">Restore</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</div>