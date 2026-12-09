<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <!-- Success message -->
                @if (session('success'))
                    <div class="text-green-600 mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Create Post button -->
                <a href="{{ route('posts.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-md">
                    Create Post
                </a>

                <h2 class="text-xl font-bold mt-6 mb-4">
                    Latest Posts
                </h2>

                <!-- Display posts -->
                @forelse ($posts as $post)

                    <div class="border p-4 mb-4 rounded-md">

                        <p class="font-bold">
                            {{ $post->user->name ?? 'Unknown user' }}
                        </p>

                        <p class="text-gray-500 text-sm">
                            {{ $post->created_at->format('M d, Y h:i A') }}
                        </p>

                        <p class="mt-2">
                            {{ $post->description }}
                        </p>

                        <p class="text-gray-400 text-sm mt-2">
                            POST#{{ $post->id }}
                        </p>

                    </div>

                @empty

                    <p>No posts available.</p>

                @endforelse

                <!-- Pagination -->
                {{ $posts->links() }}

            </div>

        </div>
    </div>

</x-app-layout>
