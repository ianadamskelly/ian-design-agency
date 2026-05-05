<x-layout
    title="Create Portal Account | Ian Design Agency"
    description="Create your client portal account for downloads, projects, and member resources."
>
    <section class="bg-agency-cream py-16 sm:py-20">
        <div class="mx-auto grid max-w-[1100px] gap-8 px-4 sm:px-6 lg:grid-cols-[0.95fr_1fr] lg:px-8">
            <div class="flex flex-col justify-center">
                <p class="mb-4 text-sm font-bold uppercase tracking-[0.16em] text-agency-primary">Portal Access</p>
                <h1 class="max-w-2xl text-4xl font-black leading-tight text-agency-dark sm:text-5xl">
                    Create your account for downloads, projects, and resources.
                </h1>
                <p class="mt-5 max-w-2xl text-lg leading-8 text-agency-gray">
                    If you have already bought a product with this email, the portal will connect your customer record when possible.
                </p>
            </div>

            <x-card class="rounded-2xl p-6 sm:p-8">
                <h2 class="text-2xl font-black text-agency-dark">Create account</h2>
                <p class="mt-2 text-sm leading-6 text-agency-gray">Use the same email you used for purchases or project communication.</p>

                <form method="POST" action="{{ route('portal.register.store') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
                    @csrf

                    <div class="sm:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-bold text-agency-dark">Full name</label>
                        <x-input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" />
                        @error('name')
                            <p class="mt-2 text-sm font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="email" class="mb-2 block text-sm font-bold text-agency-dark">Email address</label>
                        <x-input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" />
                        @error('email')
                            <p class="mt-2 text-sm font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-2 block text-sm font-bold text-agency-dark">Phone</label>
                        <x-input id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" />
                        @error('phone')
                            <p class="mt-2 text-sm font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="organization_name" class="mb-2 block text-sm font-bold text-agency-dark">Organization</label>
                        <x-input id="organization_name" name="organization_name" value="{{ old('organization_name') }}" />
                        @error('organization_name')
                            <p class="mt-2 text-sm font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-bold text-agency-dark">Password</label>
                        <x-input id="password" name="password" type="password" required autocomplete="new-password" />
                        @error('password')
                            <p class="mt-2 text-sm font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-bold text-agency-dark">Confirm password</label>
                        <x-input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" />
                    </div>

                    <div class="sm:col-span-2">
                        <x-button type="submit" class="w-full">Create portal account</x-button>
                    </div>
                </form>

                <p class="mt-6 text-center text-sm text-agency-gray">
                    Already have an account?
                    <a href="{{ route('portal.login') }}" class="font-bold text-agency-primary hover:text-[#e45500]">Log in</a>.
                </p>
            </x-card>
        </div>
    </section>
</x-layout>
