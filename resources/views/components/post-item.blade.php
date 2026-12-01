<div class="flex bg-white border border-gray-200 rounded-lg shadow-sm mb-8">
    <div class="p-5 flex-1">
        <a href="{{ route('post.show', [
            'username' => $post->user->username,
            'post' => $post->slug
        ]) }}">
            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">
                {{ $post->title }}
            </h5>
        </a>
        <div class="mb-3 font-normal text-gray-700">
            {{ Str::words($post->content, 15) }}
        </div>
        <a href="#" class="text-gray-400 text-sm">
            {{ $post->created_at->format('M d, Y') }}
            
        </a>
    </div>
    <a href="{{ route('post.show', [
            'username' => $post->user->username,
            'post' => $post->slug
        ]) }}">
        <img class="w-48 h-full max-h-64 object-cover rounded-t-lg"
            src="{{ Storage::url($post->image) }}"
            alt="" />
    </a>
</div>