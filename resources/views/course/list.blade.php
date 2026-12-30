<x-layouts.app title="Courses">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Browse and manage the training courses offered by the institute.</p>
            </div>
            <a href="{{ route('courses.create') }}"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Add Course
            </a>
        </div>

        <section class="space-y-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="w-full max-w-md space-y-1">
                <label for="course-search" class="block text-sm font-medium text-gray-700">Search Courses</label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm text-gray-700">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3">ID</th>
                            <th class="whitespace-nowrap px-4 py-3">Name</th>
                            <th class="whitespace-nowrap px-4 py-3">Duration</th>
                            <th class="whitespace-nowrap px-4 py-3">Fee</th>
                            <th class="whitespace-nowrap px-4 py-3">Difficulty</th>
                            <th class="whitespace-nowrap px-4 py-3">Active</th>
                            <th class="whitespace-nowrap px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-200">
                        @forelse($courses as $course)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-700 hover:text-blue-900 hover:underline">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-700 hover:text-blue-900 hover:underline">Edit</a>
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-4 text-center text-gray-500" colspan="7">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    let searchTimeout;
    let courseController = null;

    function buildTableRow(course) {
        const activeLabel = course.is_active ? 'Yes' : 'No';

        return `
            <tr class="hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3">${course.id}</td>
                <td class="whitespace-nowrap px-4 py-3">${course.name}</td>
                <td class="whitespace-nowrap px-4 py-3">${course.duration} weeks</td>
                <td class="whitespace-nowrap px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                <td class="whitespace-nowrap px-4 py-3">${course.difficulty}</td>
                <td class="whitespace-nowrap px-4 py-3">${activeLabel}</td>
                <td class="whitespace-nowrap px-4 py-3">
                    <div class="flex items-center gap-3">
                        <a class="font-medium text-blue-700 hover:text-blue-900 hover:underline" href="/courses/${course.id}">View</a>
                        <a class="font-medium text-blue-700 hover:text-blue-900 hover:underline" href="/courses/${course.id}/edit">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inline-flex" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Delete</button>
                    </form>
                    </div>
                </td>
            </tr>
        `;
    }

    async function searchCourses(search) {
        if (courseController) {
            courseController.abort();
        }
        courseController = new AbortController();

        try {
            const params = new URLSearchParams({ search });
            const response = await fetch(`/courses/search?${params.toString()}`, {
                headers: { 'Accept': 'application/json' },
                signal: courseController.signal,
            });

            if (!response.ok) {
                throw new Error(`HTTP status ${response.status}`);
            }

            const courses = await response.json();

            if (!Array.isArray(courses) || courses.length === 0) {
                courseResults.innerHTML = '<tr><td class="px-4 py-4 text-center text-gray-500" colspan="7">No courses found.</td></tr>';
                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            courseResults.innerHTML = '<tr><td class="px-4 py-4 text-center text-red-600" colspan="7">Could not load courses. Please try again.</td></tr>';
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        const value = this.value;
        searchTimeout = setTimeout(() => {
            searchCourses(value);
        }, 300);
    });
    </script>
</x-layouts.app>
