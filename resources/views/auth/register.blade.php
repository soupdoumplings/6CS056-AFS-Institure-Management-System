<x-layouts.app title="Register">
    <div class="mx-auto w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="font-serif text-4xl">Register</h1>
        <form action="{{ route('register.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf
            <x-errors />
            <label class="block"><span class="field-label">Name</span><input class="field-input" type="text" name="name" value="{{ old('name') }}" required autofocus></label>
            <label class="block"><span class="field-label">Email</span><input class="field-input" type="email" name="email" value="{{ old('email') }}" required></label>
            <label class="block"><span class="field-label">Password</span><input class="field-input" type="password" name="password" required></label>
            <label class="block"><span class="field-label">Confirm password</span><input class="field-input" type="password" name="password_confirmation" required></label>
            <button class="w-full cursor-pointer rounded-lg bg-blue-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-800" type="submit">Register</button>
        </form>
        <a href="{{ route('login') }}" class="mt-6 inline-block text-sm font-medium text-blue-700 hover:text-blue-900">Already have an account? Log in</a>
    </div>
</x-layouts.app>
