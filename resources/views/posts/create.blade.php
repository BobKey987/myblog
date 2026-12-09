
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Post
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('posts.store') }}" method="POST">

                    @csrf

                    <label for="description" class="block font-medium text-sm text-gray-700">
                        What's on your mind?
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="5"
                        maxlength="280"
                        placeholder="Write something..."
                        class="w-full mt-2 border-gray-300 rounded-md shadow-sm"
                    >{{ old('description') }}</textarea>

                    <!-- Validation error -->
                    @error('description')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                    <button
                        type="submit"
                        class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                    >
                        Post
                    </button>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
