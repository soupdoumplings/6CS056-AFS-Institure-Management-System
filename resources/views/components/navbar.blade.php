<header class="border-b border-black/10 bg-white/70 backdrop-blur-md">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-5 lg:px-10">
        <a href="{{ route('home') }}" class="font-serif text-3xl font-black tracking-[-0.05em] sm:text-4xl">Institute</a>
        <nav class="flex items-center gap-5 text-[0.65rem] font-bold uppercase tracking-[0.18em] sm:gap-8 sm:text-xs">
            @auth
                <a href="{{ route('students.index') }}">Students</a>
                <a href="{{ route('courses.index') }}">Courses</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endguest
        </nav>
    </div>
</header>
