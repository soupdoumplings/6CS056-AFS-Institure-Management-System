<header class="bg-slate-900 text-white shadow-sm">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-5 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-10">
        <a href="{{ route('home') }}" class="w-fit font-serif text-3xl font-bold tracking-tight">Atelier Institute</a>
        <nav aria-label="Main navigation" class="flex flex-wrap items-center gap-2 text-sm font-medium">
            @auth
                <a href="{{ route('students.index') }}" @class(['rounded-lg px-3 py-2 transition hover:bg-slate-700', 'bg-slate-700' => request()->routeIs('students.*')])>Students</a>
                <a href="{{ route('courses.index') }}" @class(['rounded-lg px-3 py-2 transition hover:bg-slate-700', 'bg-slate-700' => request()->routeIs('courses.*')])>Courses</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-lg px-3 py-2 transition hover:bg-slate-700">Log out</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('register') }}" @class(['rounded-lg px-3 py-2 transition hover:bg-slate-700', 'bg-slate-700' => request()->routeIs('register')])>Register</a>
                <a href="{{ route('login') }}" @class(['rounded-lg px-3 py-2 transition hover:bg-slate-700', 'bg-slate-700' => request()->routeIs('login')])>Login</a>
            @endguest
        </nav>
    </div>
</header>
