<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse and manage training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Create Course</a>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <div class="mb-4">
            <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..."
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
            <p id="course-search-error" class="mt-2 text-sm text-red-600" hidden></p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] border-collapse">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">ID</th>
                        <th class="border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">Name</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">Duration</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">Fee</th>
                        <th class="border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">Difficulty</th>
                        <th class="border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">Active</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results"></tbody>
            </table>
        </div>
    </section>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchError = document.querySelector('#course-search-error');
        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    signal: courseController.signal,
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Server returned ${response.status}`);
                }

                const data = await response.json();
                courseResults.innerHTML = data.courses.length
                    ? data.courses.map(buildTableRow).join('')
                    : '<tr><td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td></tr>';
                courseSearchError.hidden = true;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseSearchError.textContent = 'Unable to load courses. Please try again.';
                courseSearchError.hidden = false;
            }
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const escapeHtml = value => String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');

            return `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">${course.id}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${course.duration} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${course.difficulty}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="/courses/${course.id}" class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800">View</a>
                        <a href="/courses/${course.id}/edit" class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md border border-red-300 px-3 py-1 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        document.addEventListener('DOMContentLoaded', () => searchCourses(''));
    </script>
</x-layouts.app>
