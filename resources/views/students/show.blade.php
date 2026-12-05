<x-layouts.app :title="$student->name">
    <div class="mx-auto max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">{{ $student->name }}</h1>
                <p class="mt-1 text-sm text-slate-600">{{ $student->email }}</p>
            </div>
            <div class="flex gap-2">
                <a
                    href="{{ route('students.edit', $student) }}"
                    class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Edit
                </a>
                <form method="POST" action="{{ route('students.destroy', $student) }}">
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

        <div class="mt-6 border-t border-slate-200 pt-4 text-sm text-slate-600">
            <span class="font-semibold text-slate-700">Phone:</span>
            {{ $student->phone ?: 'Not provided' }}
        </div>

        <div class="mt-6">
            <a href="{{ route('students.index') }}" class="text-sm font-medium text-slate-700 hover:underline">
                &larr; Back to Students
            </a>
        </div>
    </div>
</x-layouts.app>
