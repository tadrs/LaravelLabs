
<div>
    <h1 class="text-2xl font-bold text-gray-900">Comments</h1>
</div> 
@foreach ($comments as $comment)
    <article class="rounded-lg border border-gray-100 bg-white p-4 shadow-xs transition hover:shadow-lg sm:p-6">
        <p class="mt-2 line-clamp-3 text-sm/relaxed text-gray-500">
            {{ $comment['content'] }}
        </p>
    </article>
@endforeach