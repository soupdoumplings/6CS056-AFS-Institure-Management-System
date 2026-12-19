<x-layouts.app title="Edit {{ $course->name }} · Atelier Institute">
    <x-page-heading eyebrow="Course edit" title="{{ $course->name }}" description="Refine the offering and keep the catalogue current." />
    <form action="{{ route('courses.update', $course) }}" method="POST" class="w-full max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @csrf
        @method('PUT')
        @include('courses._form', ['submitLabel' => 'Save changes'])
    </form>
</x-layouts.app>
