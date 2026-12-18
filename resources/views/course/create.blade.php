<x-layouts.app title="Create Course">
    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Create Course</h1>

        <form action="{{ route('courses.store') }}" method="POST" class="flex flex-col gap-5">
            @csrf
            @include('course._form')
            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Create Course</button>
                <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </section>
</x-layouts.app>
