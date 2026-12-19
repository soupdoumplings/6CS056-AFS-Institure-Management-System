<x-layouts.app title="Edit {{ $student->name }} · Atelier Institute">
    <x-page-heading eyebrow="Profile edit" title="{{ $student->name }}" description="Keep the register in impeccable order." />
    <form action="{{ route('students.update', $student) }}" method="POST" class="w-full max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @csrf
        @method('PUT')
        @include('students._form', ['submitLabel' => 'Save changes'])
    </form>
</x-layouts.app>
