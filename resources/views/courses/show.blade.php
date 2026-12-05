<x-layouts.app :title="$course->title">
    <div class="mx-auto max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-start justify-between gap-4">
            <div>
                <span class="rounded bg-slate-100 px-2.5 py-1 font-mono text-xs font-semibold text-slate-700">
                    {{ $course->code }}
                </span>
                <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $course->title }}</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Owner: {{ $course->user?->name ?? 'Unassigned' }}
                </p>
            </div>
            <div class="flex gap-2">
                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Edit
                </a>
                <form method="POST" action="{{ route('courses.destroy', $course) }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="cursor-pointer rounded-md bg-rose-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-rose-700"
                    >
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-6 border-t border-slate-200 pt-4">
            <h2 class="text-sm font-semibold text-slate-700">Description</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                {{ $course->description ?: 'No description provided.' }}
            </p>
        </div>

        <div class="mt-6">
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-slate-700 hover:underline">
                &larr; Back to Courses
            </a>
        </div>
    </div>
</x-layouts.app>
