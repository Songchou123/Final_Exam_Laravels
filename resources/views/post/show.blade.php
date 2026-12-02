<x-app-layout>
    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <h1 class="text-3xl text-center font-bold text-gray-900 mb-6 bg-gray-200 p-3 rounded-lg">
                    {{ $post->title }}
                </h1>
                <!-- User Avatar -->
                <div class="flex items-center gap-4">
                    <x-user-avatar :user="$post->user"></x-user-avatar>

                    <div>
                        <div class="flex gap-2">
                            <a href="{{ route('profile.show', $post->user) }}"
                                class="text-lg font-semibold hover:underline">
                                {{ $post->user->name }}
                            </a>
                            &middot;
                            <a href="#" class="text-green-500">Follow</a>
                        </div>
                        <div class="text-gray-500 text-sm">
                            <span>
                                {{ $post->created_at->format('M d, Y') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Edit and Delete -->
                @if ($post->user_id === Auth::id() || Auth::user()?->role === 'admin')
                    <div class="py-4 mt-8 border-t border-b border-gray-200">
                        <x-primary-button href="{{ route('post.edit', $post->slug) }}">
                            Edit Post
                        </x-primary-button>
                        <form method="post" action="{{ route('post.destroy', $post) }}" class="inline-block">
                            @csrf
                            @method('delete')
                            <x-danger-button>
                                Delete Post
                            </x-danger-button>
                        </form>
                    </div>
                @endif

                <!-- Content section -->
                <div class="mt-8">
                    <img class="w-full" src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
                    <div class="mt-4">
                        {{ $post->content }}
                    </div>
                </div>

                <div class="mt-6">
                    <span class="px-3 py-2 bg-gray-200 rounded-lg">
                        {{ $post->category->name }}
                    </span>
                </div>

                <!-- Comments Section -->
                <x-comment-section :post="$post"></x-comment-section>
            </div>
        </div>
</x-app-layout>