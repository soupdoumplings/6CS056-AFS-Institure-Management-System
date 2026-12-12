<x-layouts.app title="Students · Atelier Institute">
    <x-page-heading
        eyebrow="The register"
        title="Students"
        description="The people shaping the next chapter. Keep every profile considered, current and easy to find."
        action-label="Add student"
        :action-url="route('students.create')"
    />

    <div class="mb-8 max-w-xl">
        <label for="student-search" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em]">Search students</label>
        <input type="search" id="student-search" placeholder="Search students..." class="w-full border border-black/20 bg-white px-4 py-3 text-sm outline-none transition focus:border-black">
    </div>

    <p id="student-search-error" class="mb-5 hidden text-sm text-[#8d2445]" role="alert"></p>

    <div id="student-results" class="grid gap-5 md:grid-cols-2 xl:grid-cols-4"></div>

    <div id="student-pagination" class="mt-8 flex items-center justify-between border-t border-black/15 pt-5">
        <button type="button" id="student-previous" disabled class="border border-black px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] disabled:cursor-not-allowed disabled:opacity-40">Previous</button>
        <span id="student-page" class="text-xs font-bold uppercase tracking-[0.16em]">Page 1</span>
        <button type="button" id="student-next" class="border border-black px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] disabled:cursor-not-allowed disabled:opacity-40">Next</button>
    </div>

    <script>
        const studentSearchInput = document.querySelector('#student-search');
        const studentResults = document.querySelector('#student-results');
        const studentSearchError = document.querySelector('#student-search-error');
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();
            const parameters = new URLSearchParams({
                search: studentSearchInput.value,
                page,
            });

            try {
                const response = await fetch(`{{ route('students.data') }}?${parameters}`, {
                    headers: { Accept: 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error('Unable to load students.');
                }

                const data = await response.json();
                studentResults.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
                studentSearchError.classList.add('hidden');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentSearchError.textContent = 'Students could not be loaded. Please try again.';
                studentSearchError.classList.remove('hidden');
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<div class="col-span-full bg-[#f8f6f1] px-6 py-20 text-center"><p class="font-serif text-3xl tracking-[-0.04em]">No students found.</p></div>';
            }

            return data.students.map((student) => `
                <article class="student-card group flex min-h-72 flex-col justify-between p-6">
                    <div class="flex items-start justify-between gap-4">
                        <span class="text-xs font-bold tracking-[0.16em] text-[#8d2445]">${String(student.id).padStart(3, '0')}</span>
                        <a href="/students/${student.id}" class="text-[0.62rem] font-bold uppercase tracking-[0.16em] underline underline-offset-4">View profile</a>
                    </div>
                    <div>
                        <h2 class="font-serif text-3xl leading-none tracking-[-0.04em]">${escapeHtml(student.name)}</h2>
                        <p class="mt-3 truncate text-sm text-black/60">${escapeHtml(student.email)}</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-black/45">${escapeHtml(student.phone)}</p>
                    </div>
                </article>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
        }

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';

            return element.innerHTML;
        }

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });

        document.addEventListener('DOMContentLoaded', () => loadStudents());
    </script>
</x-layouts.app>
