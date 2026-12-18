<x-layouts.app title="Login">
    <div class="flex min-h-[60vh] items-center justify-center">
        <section class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Login</h1>

            <form action="{{ route('login.submit') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                <x-form-input name="email" label="Email" type="email" :value="old('email')" />
                <x-form-input name="password" label="Password" type="password" />

                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Login</button>
                <a href="{{ route('register') }}" class="text-center text-sm font-medium text-blue-600 hover:text-blue-700">Register</a>
            </form>
        </section>
    </div>
</x-layouts.app>
