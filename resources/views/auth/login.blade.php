<x-layouts.app title="Login">
    <div class="mx-auto max-w-md">
        <h1 class="font-serif text-4xl">Login</h1>
        <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf
            <x-errors />
            <label class="block"><span class="field-label">Email</span><input class="field-input" type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <label class="block"><span class="field-label">Password</span><input class="field-input" type="password" name="password" required></label>
            <button class="bg-[#171717] px-6 py-3 text-xs font-bold uppercase text-white" type="submit">Login</button>
        </form>
    </div>
</x-layouts.app>
