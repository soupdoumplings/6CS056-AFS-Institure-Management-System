<x-layouts.app title="Home">
    <section class="home-hero relative overflow-hidden px-6 py-8 sm:px-10 sm:py-12 lg:px-14 lg:py-16">
        <div class="relative z-10 grid gap-12 lg:grid-cols-[1.35fr_0.65fr] lg:items-end">
            <div>
                <p class="mb-8 text-[0.65rem] font-bold uppercase tracking-[0.28em] text-[#8d2445]">Issue 05 · Academic office</p>
                <h1 class="max-w-4xl font-serif text-6xl leading-[0.78] tracking-[-0.075em] sm:text-8xl lg:text-[9.5rem]">The art of<br><span class="italic">moving</span> forward.</h1>
            </div>

            <div class="max-w-sm border-l border-black/25 pl-5 text-sm leading-7 text-black/70 lg:mb-3">
                <p>One considered place for the people, programmes and possibilities that shape your institute.</p>
                <p class="mt-5 text-[0.65rem] font-bold uppercase tracking-[0.18em] text-black">Training institute management system</p>
            </div>
        </div>

        <div class="relative z-10 mt-14 grid gap-px border-y border-black/20 bg-black/20 md:grid-cols-3">
            <div class="bg-[#f8f6f1] p-6 sm:p-8">
                <span class="text-xs font-bold tracking-[0.16em] text-[#8d2445]">01</span>
                <h2 class="mt-12 font-serif text-4xl leading-none tracking-[-0.05em]">The register</h2>
                <p class="mt-4 max-w-xs text-sm leading-6 text-black/65">Keep every student profile precise, current and ready for the next chapter.</p>
                <a href="{{ route('students.index') }}" class="home-link mt-8">View students <span aria-hidden="true">↗</span></a>
            </div>

            <div class="bg-[#e8b4ca] p-6 sm:p-8">
                <span class="text-xs font-bold tracking-[0.16em] text-[#6b263d]">02</span>
                <h2 class="mt-12 font-serif text-4xl leading-none tracking-[-0.05em]">The edit</h2>
                <p class="mt-4 max-w-xs text-sm leading-6 text-black/70">Shape a course catalogue with clarity, character and a point of view.</p>
                <a href="{{ route('courses.index') }}" class="home-link mt-8">View courses <span aria-hidden="true">↗</span></a>
            </div>

            <div class="bg-[#211e1e] p-6 text-[#f8f6f1] sm:p-8">
                <span class="text-xs font-bold tracking-[0.16em] text-[#f2b4cc]">03</span>
                <h2 class="mt-12 font-serif text-4xl leading-none tracking-[-0.05em]">The future</h2>
                <p class="mt-4 max-w-xs text-sm leading-6 text-white/65">Thoughtful records make room for work worth noticing.</p>
                @guest
                    <a href="{{ route('register') }}" class="home-link home-link-light mt-8">Create an account <span aria-hidden="true">↗</span></a>
                @endguest
            </div>
        </div>
    </section>
</x-layouts.app>
