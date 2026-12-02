@props(['post'])

<div class="mt-10 border-t border-gray-200 pt-6">

    <h2 class="text-2xl font-bold mb-6">
        Comments ({{ $post->comments->count() }})
    </h2>

    <!-- Comment Form -->
    @auth
        <form action="{{ route('comments.store', $post) }}" method="POST">
            @csrf

            <textarea name="content" rows="4" placeholder="Write your comment..."
                class="w-full border-gray-300 rounded-lg shadow-sm">{{ old('content') }}</textarea>

            @error('content')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <div class="mt-3">
                <x-primary-button>
                    Post Comment
                </x-primary-button>
            </div>
        </form>
    @else
        <p class="text-gray-600">
            Please <a href="{{ route('login') }}" class="text-blue-600 underline">login</a>
            to write a comment.
        </p>
    @endauth

    <!-- Comment List -->
    <div class="mt-8 space-y-6">
        @forelse ($post->comments as $comment)
            <div class="border-b border-gray-200 pb-4">

                <div class="flex items-center gap-3">
                    <x-user-avatar :user="$comment->user" />

                    <div>
                        <p class="font-semibold">
                            {{ $comment->user->name }}
                        </p>

                        <p class="text-gray-500 text-sm">
                            {{ $comment->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>

                <p class="mt-3 text-gray-700">
                    {{ $comment->content }}
                </p>

                @auth
                    @if (
                            auth()->user()->role === 'admin' ||
                            (
                                auth()->user()->role === 'author' &&
                                $post->user_id === auth()->id()
                            )
                        )
                        <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="mt-3">
                            @csrf
                            @method('DELETE')

                            <button type="submit" 
                                class="text-red-600 hover:text-red-800 text-sm font-medium">
                                Delete
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
        @empty
            <p class="text-gray-500">
                No comments yet. Be the first to comment!
            </p>
        @endforelse
    </div>
</div>