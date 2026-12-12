<x-layouts.app title="Courses · Atelier Institute">
    <x-page-heading
        eyebrow="The course edit"
        title="Courses"
        description="A considered catalogue of learning experiences—each one built to move a career forward."
        action-label="Add course"
        :action-url="route('courses.create')"
    />

    <div class="mb-8 max-w-xl">
        <label for="course-search" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em]">Search courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." class="w-full border border-black/20 bg-white px-4 py-3 text-sm outline-none transition focus:border-black">
    </div>

    <p id="course-search-error" class="mb-5 hidden text-sm text-[#8d2445]" role="alert"></p>

    <div id="course-results" class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($courses as $course)
            <article class="student-card group flex min-h-72 flex-col justify-between p-6">
                <div class="flex items-start justify-between gap-4">
                    <span @class([
                        'course-tag',
                        'bg-[#d8e7d9] text-[#24533a]' => $course->difficulty === 'Easy',
                        'bg-[#e9ddbb] text-[#69551b]' => $course->difficulty === 'Medium',
                        'bg-[#ead5d9] text-[#6b263d]' => $course->difficulty === 'Hard',
                    ])>{{ $course->difficulty }}</span>
                    <a href="{{ route('courses.show', $course) }}" class="text-[0.62rem] font-bold uppercase tracking-[0.16em] underline underline-offset-4" aria-label="View {{ $course->name }}">View course</a>
                </div>
                <div>
                    <h2 class="font-serif text-3xl leading-[0.95] tracking-[-0.04em]">{{ $course->name }}</h2>
                    <p class="mt-3 line-clamp-2 text-sm leading-6 text-black/60">{{ $course->description }}</p>
                    <div class="mt-5 flex items-center justify-between border-t border-black/15 pt-4 text-[0.65rem] font-bold uppercase tracking-[0.14em] text-black/55">
                        <span>{{ $course->duration }} weeks</span>
                        <span>Rs. {{ number_format((float) $course->fee, 2) }}</span>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-[#f8f6f1] px-6 py-20 text-center">
                <p class="font-serif text-3xl tracking-[-0.04em]">The course edit is waiting for its opening story.</p>
                <a href="{{ route('courses.create') }}" class="mt-5 inline-block border-b border-black text-xs font-bold uppercase tracking-[0.16em]">Add a course</a>
            </div>
        @endforelse
    </div>

    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchError = document.querySelector('#course-search-error');
        let courseSearchTimeout;
        let courseSearchController = null;

        async function searchCourses(search) {
            if (courseSearchController) {
                courseSearchController.abort();
            }

            courseSearchController = new AbortController();
            const parameters = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${parameters}`, {
                    headers: { Accept: 'application/json' },
                    signal: courseSearchController.signal,
                });

                if (!response.ok) {
                    throw new Error('Unable to load courses.');
                }

                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map(buildCourseCard).join('')
                    : emptyCourseState();
                courseSearchError.classList.add('hidden');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseSearchError.textContent = 'Courses could not be loaded. Please try again.';
                courseSearchError.classList.remove('hidden');
            }
        }

        courseSearchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);
            courseSearchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';

            return element.innerHTML;
        }

        function buildCourseCard(course) {
            const difficultyClasses = {
                Easy: 'bg-[#d8e7d9] text-[#24533a]',
                Medium: 'bg-[#e9ddbb] text-[#69551b]',
                Hard: 'bg-[#ead5d9] text-[#6b263d]',
            };

            return `
                <article class="student-card group flex min-h-72 flex-col justify-between p-6">
                    <div class="flex items-start justify-between gap-4">
                        <span class="course-tag ${difficultyClasses[course.difficulty] ?? ''}">${escapeHtml(course.difficulty)}</span>
                        <a href="/courses/${course.id}" class="text-[0.62rem] font-bold uppercase tracking-[0.16em] underline underline-offset-4">View course</a>
                    </div>
                    <div>
                        <h2 class="font-serif text-3xl leading-[0.95] tracking-[-0.04em]">${escapeHtml(course.name)}</h2>
                        <p class="mt-3 line-clamp-2 text-sm leading-6 text-black/60">${escapeHtml(course.description)}</p>
                        <div class="mt-5 flex items-center justify-between border-t border-black/15 pt-4 text-[0.65rem] font-bold uppercase tracking-[0.14em] text-black/55">
                            <span>${course.duration} weeks</span>
                            <span>Rs. ${Number(course.fee).toFixed(2)}</span>
                        </div>
                    </div>
                </article>
            `;
        }

        function emptyCourseState() {
            return '<div class="col-span-full bg-[#f8f6f1] px-6 py-20 text-center"><p class="font-serif text-3xl tracking-[-0.04em]">No courses found.</p></div>';
        }
    </script>
</x-layouts.app>
