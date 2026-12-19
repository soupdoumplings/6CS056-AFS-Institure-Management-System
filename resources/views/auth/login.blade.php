<x-layouts.app title="Login">
    <div class="mx-auto w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="font-serif text-4xl">Login</h1>
        <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf
            <x-errors />
            <label class="block"><span class="field-label">Email</span><input class="field-input" type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <label class="block"><span class="field-label">Password</span><input class="field-input" type="password" name="password" required></label>
            <button class="w-full cursor-pointer rounded-lg bg-blue-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-800" type="submit">Login</button>
        </form>
        <a href="{{ route('register') }}" class="mt-6 inline-block text-sm font-medium text-blue-700 hover:text-blue-900">Create an account</a>
    </div>
</x-layouts.app>
