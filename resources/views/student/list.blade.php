<x-layouts.app title="Students">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-600">View and manage student records enrolled with the institute.</p>
            </div>
            <a href="{{ route('students.create') }}"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Add Student
            </a>
        </div>

        <section class="space-y-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="w-full max-w-md space-y-1">
                <label for="student-search" class="block text-sm font-medium text-gray-700">Search Students</label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search by name or email..."
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm text-gray-700">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3">ID</th>
                            <th class="whitespace-nowrap px-4 py-3">Name</th>
                            <th class="whitespace-nowrap px-4 py-3">Email</th>
                            <th class="whitespace-nowrap px-4 py-3">Phone</th>
                            <th class="whitespace-nowrap px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-200">
                        {{-- Students will be loaded using Fetch API --}}
                    </tbody>
                </table>
            </div>

            <div id="student-pagination" class="flex flex-col gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <span id="student-page" class="text-sm text-gray-600">Page 1 of 1</span>
                <div class="flex gap-2">
                    <button type="button" id="student-previous" disabled
                            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                        Previous
                    </button>
                    <button type="button" id="student-next" disabled
                            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                        Next
                    </button>
                </div>
            </div>
        </section>
    </div>

    <script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    const studentSearchInput = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const previousButton = document.querySelector('#student-previous');
    const nextButton = document.querySelector('#student-next');
    const pageLabel = document.querySelector('#student-page');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    function renderStudents(data) {
        if (!data.students || data.students.length === 0) {
            return '<tr><td class="px-4 py-4 text-center text-gray-500" colspan="5">No students found.</td></tr>';
        }

        return data.students.map(student => `
            <tr class="hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3">${student.id}</td>
                <td class="whitespace-nowrap px-4 py-3">${student.name}</td>
                <td class="whitespace-nowrap px-4 py-3">${student.email}</td>
                <td class="whitespace-nowrap px-4 py-3">${student.phone ?? ''}</td>
                <td class="whitespace-nowrap px-4 py-3">
                    <div class="flex items-center gap-3">
                        <a class="font-medium text-blue-700 hover:text-blue-900 hover:underline" href="/students/${student.id}">View</a>
                        <a class="font-medium text-blue-700 hover:text-blue-900 hover:underline" href="/students/${student.id}/edit">Edit</a>
                    <form action="/students/${student.id}" method="POST" class="inline-flex" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Delete</button>
                    </form>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function updateStudentPagination(currentPage, lastPage) {
        previousButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= lastPage;
        pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
    }

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        try {
            const search = studentSearchInput.value.trim();
            const params = new URLSearchParams({
                page: String(page),
                search,
            });

            const response = await fetch(`/students/data?${params.toString()}`, {
                headers: { 'Accept': 'application/json' },
                signal: studentController.signal,
            });

            if (!response.ok) {
                throw new Error(`HTTP status ${response.status}`);
            }

            const data = await response.json();

            studentTableBody.innerHTML = renderStudents(data);
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            studentTableBody.innerHTML = '<tr><td class="px-4 py-4 text-center text-red-600" colspan="5">Failed to load students.</td></tr>';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    nextButton.addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    previousButton.addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    studentSearchInput.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 300);
    });
    </script>
</x-layouts.app>
