<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="flex">
                    <div class="flex-1 pr-2">
                        <h1 class="text-3xl">{{ $user->name }}</h1>
                        <div class="mt-4">
                            @forelse ($posts as $post)
                                <x-post-item :post="$post"></x-post-item>
                            @empty
                                <div class="text-center text-gray-400 py-10">No Posts Found</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="w-[150px] md:w-[200] lg:w-[250px]  border-l px-8">
                        <x-user-avatar :user="$user"></x-user-avatar>
                        <h3>{{ $user->name }}</h3>
                        <p class="text-gray-500"> 10k followers</p>
                        <p>
                            {{ $user->bio }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>