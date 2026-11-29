<x-app-layout>
    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-6">
                    {{ $post->title }}
                </h1>
                <div class="flex items-center gap-4">
                    @if($post->user->image)
                        <img class="w-16 h-16 rounded-full object-cover" src="{{ $post->user->imageUrl() }}" alt="{{ $post->user->name }}">
                    @else
                        <img src=https://imgs.search.brave.com/OL41hFUiRJsvDDyKq8ceyBiXDE2lKJIXGm0lQUMBM_c/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9zdGF0/aWMudmVjdGVlenku/Y29tL3N5c3RlbS9y/ZXNvdXJjZXMvdGh1/bWJuYWlscy8wODUv/NjYxLzA1My9zbWFs/bC9taW5pbWFsaXN0/LWJsYWNrLW91dGxp/bmUtZGVmYXVsdC11/c2VyLXByb2ZpbGUt/YXZhdGFyLXNpbGhv/dWV0dGUtc2lnbi1p/Y29uLXZlY3Rvci5q/cGc" alt="avatar">
                    @endif
                    <div>
                        <h3 class="text-lg font-semibold">
                            {{ $post->user->name }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>