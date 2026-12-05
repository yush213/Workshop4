<x-layouts.app title="Edit Course">
    <div class="mx-auto max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Edit Course</h1>

        <form method="POST" action="{{ route('courses.update', $course) }}" class="mt-6 flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div>
                <label for="code" class="block text-sm font-medium text-slate-700">Course Code</label>
                <input
                    id="code"
                    name="code"
                    type="text"
                    value="{{ old('code', $course->code) }}"
                    required
                    class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                >
                @error('code')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700">Course Title</label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title', $course->title) }}"
                    required
                    class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                >
                @error('title')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                >{{ old('description', $course->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="cursor-pointer rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700"
                >
                    Update Course
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
