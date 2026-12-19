<x-layouts.app title="Add student · Atelier Institute">
    <x-page-heading eyebrow="New profile" title="A fresh face" description="Add a student to the institute register. The details can always be refined later." />
    <form action="{{ route('students.store') }}" method="POST" class="w-full max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @csrf
        @include('students._form', ['submitLabel' => 'Create student'])
    </form>
</x-layouts.app>
