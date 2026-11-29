<x-app-layout>
    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-6">
                    {{ $post->title }}
                </h1>
                <!-- User Avatar -->
                <div class="flex items-center gap-4">
                    @if($post->user->image)
                        <img class="w-20 h-20 rounded-full object-cover" src="{{ $post->user->imageUrl() }}"
                            alt="{{ $post->user->name }}">
                    @else
                        <img src=https://imgs.search.brave.com/OL41hFUiRJsvDDyKq8ceyBiXDE2lKJIXGm0lQUMBM_c/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9zdGF0/aWMudmVjdGVlenku/Y29tL3N5c3RlbS9y/ZXNvdXJjZXMvdGh1/bWJuYWlscy8wODUv/NjYxLzA1My9zbWFs/bC9taW5pbWFsaXN0/LWJsYWNrLW91dGxp/bmUtZGVmYXVsdC11/c2VyLXByb2ZpbGUt/YXZhdGFyLXNpbGhv/dWV0dGUtc2lnbi1p/Y29uLXZlY3Rvci5q/cGc"
                            alt="avatar">
                    @endif
                    <div>
                        <div class="flex gap-2">
                            <h3 class="text-lg font-semibold">
                                {{ $post->user->name }}
                            </h3>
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

                <!-- Clap Section -->
                <div class="mt-8 p-4 border-b border-t gap-2">
                    <button class="flex text-gray-500 hover:text-gray-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                        </svg>
                        1.5k
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>