<x-layouts.app title="Course Details">
    <section class="mx-auto w-full max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Course Details</h1>

        <div class="grid grid-cols-1 gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 md:grid-cols-2">
            <p><span class="block text-sm text-gray-500">ID</span><span class="font-semibold text-gray-900">{{ $course->id }}</span></p>
            <p><span class="block text-sm text-gray-500">Name</span><span class="font-semibold text-gray-900">{{ $course->name }}</span></p>
            <p class="md:col-span-2"><span class="block text-sm text-gray-500">Description</span><span class="text-gray-900">{{ $course->description }}</span></p>
            <p><span class="block text-sm text-gray-500">Duration</span><span class="font-semibold text-gray-900">{{ $course->duration }} weeks</span></p>
            <p><span class="block text-sm text-gray-500">Fee</span><span class="font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</span></p>
            <p><span class="block text-sm text-gray-500">Difficulty</span><span class="font-semibold text-gray-900">{{ $course->difficulty }}</span></p>
            <p><span class="block text-sm text-gray-500">Active</span><span class="font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</span></p>
        </div>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Edit Course</a>
            <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">Back to Courses</a>
        </div>
    </section>
</x-layouts.app>
