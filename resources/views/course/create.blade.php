<x-layouts.app title="Create Course">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-semibold text-gray-900">Create Course</h1>
        <form action="{{ route('courses.store') }}" method="POST"
              class="space-y-5 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            @csrf
            <x-courses.form :course="new \App\Models\Course(['is_active' => true])" />
            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Create Course
                </button>
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>