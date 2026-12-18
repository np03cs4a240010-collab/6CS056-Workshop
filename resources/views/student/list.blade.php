<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Browse and manage registered students.</p>
        </div>
        <a href="{{ route('students.create') }}" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Create Student</a>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <div class="mb-4">
            <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search" placeholder="Search students..."
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
            <p id="student-search-error" class="mt-2 text-sm text-red-600" hidden></p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] border-collapse">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">ID</th>
                        <th class="border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">Name</th>
                        <th class="border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">Email</th>
                        <th class="border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">Phone</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body"></tbody>
            </table>
        </div>

        <div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-3">
            <button type="button" id="student-previous" disabled class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next" disabled class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </section>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({ search, page });
            const tableBody = document.querySelector('#student-table-body');
            const errorMessage = document.querySelector('#student-search-error');

            try {
                const response = await fetch(`{{ route('students.data') }}?${params}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Server returned ${response.status}`);
                }

                const data = await response.json();
                tableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
                errorMessage.hidden = true;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                errorMessage.textContent = 'Unable to load students. Please try again.';
                errorMessage.hidden = false;
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td></tr>';
            }

            const escapeHtml = value => String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');

            return data.students.map(student => `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">${student.id}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(student.phone)}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="/students/${student.id}" class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800">View</a>
                        <a href="/students/${student.id}/edit" class="text-sm font-medium text-blue-600 hover:text-blue-800">Edit</a>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
        }

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>
