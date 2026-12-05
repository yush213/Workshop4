<x-layouts.app title="Courses">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Courses</h1>
            <p class="mt-1 text-sm text-slate-600">
                @if (auth()->user()->role === 'admin')
                    Showing all courses across the institute.
                @else
                    Showing courses you created.
                @endif
            </p>
        </div>
        <a
            href="{{ route('courses.create') }}"
            class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700"
        >
            New Course
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        @if ($courses->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">
                No courses found. Create your first course to get started.
            </div>
        @else
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-6 py-3">Code</th>
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Owner</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @foreach ($courses as $course)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-700">
                                {{ $course->code }}
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-900">
                                <a href="{{ route('courses.show', $course) }}" class="hover:underline">
                                    {{ $course->title }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $course->user?->name ?? 'Unassigned' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a
                                        href="{{ route('courses.show', $course) }}"
                                        class="text-sm font-medium text-slate-700 hover:text-slate-900"
                                    >
                                        View
                                    </a>
                                    <a
                                        href="{{ route('courses.edit', $course) }}"
                                        class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
                                    >
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('courses.destroy', $course) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="cursor-pointer text-sm font-medium text-rose-600 hover:text-rose-800"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-layouts.app>
