<x-layout
    title="Client Portal Login | Ian Design Agency"
    description="Log in to access your orders, downloads, projects, and client resources."
>
    <section class="bg-agency-cream py-16 sm:py-20">
        <div class="mx-auto grid max-w-[1100px] gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_0.9fr] lg:px-8">
            <div class="flex flex-col justify-center">
                <p class="mb-4 text-sm font-bold uppercase tracking-[0.16em] text-agency-primary">Client Portal</p>
                <h1 class="max-w-2xl text-4xl font-black leading-tight text-agency-dark sm:text-5xl">
                    Access your project space, downloads, and client resources.
                </h1>
                <p class="mt-5 max-w-2xl text-lg leading-8 text-agency-gray">
                    Use your portal account to return to paid downloads, review project progress, and manage your relationship with Ian Design Agency.
                </p>
            </div>

            <x-card class="rounded-2xl p-6 sm:p-8">
                <h2 class="text-2xl font-black text-agency-dark">Log in</h2>
                <p class="mt-2 text-sm leading-6 text-agency-gray">Enter the email and password connected to your portal account.</p>

                <form method="POST" action="{{ route('portal.login.store') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-bold text-agency-dark">Email address</label>
                        <x-input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" />
                        @error('email')
                            <p class="mt-2 text-sm font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-bold text-agency-dark">Password</label>
                        <x-input id="password" name="password" type="password" required autocomplete="current-password" />
                        @error('password')
                            <p class="mt-2 text-sm font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-3 text-sm font-semibold text-agency-gray">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-agency-border text-agency-primary focus:ring-agency-primary">
                        Remember this device
                    </label>

                    <x-button type="submit" class="w-full">Log in to portal</x-button>
                </form>

                <p class="mt-6 text-center text-sm text-agency-gray">
                    Need an account?
                    <a href="{{ route('portal.register') }}" class="font-bold text-agency-primary hover:text-[#e45500]">Create one here</a>.
                </p>
            </x-card>
        </div>
    </section>
</x-layout>
