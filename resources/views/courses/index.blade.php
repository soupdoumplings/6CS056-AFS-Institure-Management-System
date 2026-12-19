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

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full min-w-[650px] text-left text-sm">
            <thead class="bg-slate-50 text-slate-600"><tr><th class="px-5 py-4">Course</th><th class="px-5 py-4">Difficulty</th><th class="px-5 py-4">Duration</th><th class="px-5 py-4">Fee</th><th class="px-5 py-4">Action</th></tr></thead>
            <tbody id="course-results" class="divide-y divide-slate-100">
                @forelse ($courses as $course)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4"><span class="font-semibold text-slate-900">{{ $course->name }}</span><p class="mt-1 text-slate-500">{{ $course->description }}</p></td>
                        <td class="whitespace-nowrap px-5 py-4">{{ $course->difficulty }}</td>
                        <td class="whitespace-nowrap px-5 py-4">{{ $course->duration }} weeks</td>
                        <td class="whitespace-nowrap px-5 py-4">Rs. {{ number_format((float) $course->fee, 2) }}</td>
                        <td class="whitespace-nowrap px-5 py-4"><a href="{{ route('courses.show', $course) }}" class="font-semibold text-blue-700 hover:text-blue-900">View course</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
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
            return `
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-4"><span class="font-semibold text-slate-900">${escapeHtml(course.name)}</span><p class="mt-1 text-slate-500">${escapeHtml(course.description)}</p></td>
                    <td class="whitespace-nowrap px-5 py-4">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-5 py-4">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-5 py-4">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-5 py-4"><a href="/courses/${course.id}" class="font-semibold text-blue-700 hover:text-blue-900">View course</a></td>
                </tr>
            `;
        }

        function emptyCourseState() {
            return '<tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">No courses found.</td></tr>';
        }

    </script>
</x-layouts.app>
