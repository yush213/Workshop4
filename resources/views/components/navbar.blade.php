<nav class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-semibold tracking-tight text-slate-900">
            Training Institute
        </a>

        <div class="flex items-center gap-4">
            @auth
                <a
                    href="{{ route('courses.index') }}"
                    class="text-sm font-medium text-slate-700 transition hover:text-slate-900"
                >
                    Courses
                </a>
                <a
                    href="{{ route('students.index') }}"
                    class="text-sm font-medium text-slate-700 transition hover:text-slate-900"
                >
                    Students
                </a>
                <span class="hidden rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700 sm:inline-flex">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-md bg-slate-900 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-slate-700"
                    >
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                @if (Route::has('login'))
                    <a
                        href="{{ route('login') }}"
                        class="text-sm font-medium text-slate-700 transition hover:text-slate-900"
                    >
                        Login
                    </a>
                @endif
                @if (Route::has('register'))
                    <a
                        href="{{ route('register') }}"
                        class="rounded-md bg-slate-900 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-slate-700"
                    >
                        Register
                    </a>
                @endif
            @endguest
        </div>
    </div>
</nav>
