<x-layouts.app title="Register">
    <div class="mx-auto max-w-md">
        <h1 class="font-serif text-4xl">Register</h1>
        <form action="{{ route('register.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf
            <x-errors />
            <label class="block"><span class="field-label">Name</span><input class="field-input" type="text" name="name" value="{{ old('name') }}" required autofocus></label>
            <label class="block"><span class="field-label">Email</span><input class="field-input" type="email" name="email" value="{{ old('email') }}" required></label>
            <label class="block"><span class="field-label">Password</span><input class="field-input" type="password" name="password" required></label>
            <label class="block"><span class="field-label">Confirm password</span><input class="field-input" type="password" name="password_confirmation" required></label>
            <button class="bg-[#171717] px-6 py-3 text-xs font-bold uppercase text-white" type="submit">Register</button>
        </form>
    </div>
</x-layouts.app>
