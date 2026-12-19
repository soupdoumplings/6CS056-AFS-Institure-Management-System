<x-layouts.app title="Edit Course">
    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Edit Course</h1>
    <form action="{{ route('courses.update', $course) }}" method="POST" class="w-full max-w-3xl space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @csrf
        @method('PUT')
        @include('course._form')
        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button type="submit" class="cursor-pointer rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">Update Course</button>
            <a href="{{ route('courses.show', $course) }}" class="rounded-lg px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100">Cancel</a>
        </div>
    </form>
</x-layouts.app>
