<x-layouts.app title="Training Institute">
    <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">
            Training Institute Portal
        </h1>
        <p class="mt-3 max-w-2xl text-base text-slate-600">
            Manage institute courses and students with role-based authentication and authorization.
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
            @auth
                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700"
                >
                    View Courses
                </a>
                <a
                    href="{{ route('students.index') }}"
                    class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    View Students
                </a>
            @endauth

            @guest
                @if (Route::has('login'))
                    <a
                        href="{{ route('login') }}"
                        class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700"
                    >
                        Login
                    </a>
                @endif
                @if (Route::has('register'))
                    <a
                        href="{{ route('register') }}"
                        class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                    >
                        Register
                    </a>
                @endif
            @endguest
        </div>
    </div>
</x-layouts.app>
