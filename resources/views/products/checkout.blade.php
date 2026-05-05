<x-layout title="Checkout: {{ $product->title }}">
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Checkout</p>
            <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-5xl">{{ $product->title }}</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/75">Choose manual confirmation or pay securely with Sifalopay.</p>
        </div>
    </section>

    <x-section tone="cream">
        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-agency-border bg-white p-4 text-sm font-semibold text-agency-dark shadow-agency-soft">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-[0.8fr_1.2fr]">
            <x-card>
                <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Order summary</p>
                <h2 class="mt-3 font-heading text-2xl font-extrabold">{{ $product->title }}</h2>
                <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $product->short_description }}</p>
                <p class="mt-5 font-heading text-3xl font-extrabold">{{ $product->currency }} {{ number_format((float) $product->active_price, 2) }}</p>
                <p class="mt-5 text-sm leading-6 text-agency-gray">Manual payment creates a pending order with proof upload. Sifalopay sends you straight to hosted checkout.</p>
            </x-card>

            <form method="post" action="{{ route('checkout.store', $product) }}" data-event="order_created" data-label="{{ str($product->title)->slug('_') }}" class="rounded-[20px] border border-agency-border bg-white p-6 shadow-agency-soft">
                @csrf
                <x-honeypot />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-input label="Name" name="name" value="{{ old('name') }}" required />
                    <x-input label="Email" name="email" type="email" value="{{ old('email') }}" required />
                    <x-input label="WhatsApp" name="phone" value="{{ old('phone') }}" />
                    <x-input label="Organization" name="organization_name" value="{{ old('organization_name') }}" />
                    <x-textarea label="Payment note or question" name="notes" class="sm:col-span-2" />
                </div>
                <label class="mt-5 flex gap-3 rounded-2xl border border-agency-border bg-agency-cream p-4 text-sm leading-6 text-agency-gray">
                    <input type="checkbox" name="newsletter_opt_in" value="1" class="mt-1 rounded border-agency-border text-agency-primary" @checked(old('newsletter_opt_in'))>
                    <span>Send me occasional practical emails about branding, websites, school marketing, and useful resources.</span>
                </label>
                <div class="mt-6">
                    <p class="text-sm font-semibold text-agency-dark">Payment option</p>
                    <div class="mt-3 grid gap-3 md:grid-cols-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="manual" class="peer sr-only" @checked(old('payment_method', 'manual') === 'manual') required>
                            <span class="block rounded-2xl border border-agency-border p-4 transition peer-checked:border-agency-primary peer-checked:ring-2 peer-checked:ring-agency-primary/20">
                                <span class="block font-heading text-lg font-extrabold text-agency-dark">Manual payment</span>
                                <span class="mt-2 block text-sm leading-6 text-agency-gray">Create a pending order, pay manually, then upload proof for admin confirmation.</span>
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="sifalopay" class="peer sr-only" @checked(old('payment_method') === 'sifalopay') required>
                            <span class="block rounded-2xl border border-agency-border p-4 transition peer-checked:border-agency-primary peer-checked:ring-2 peer-checked:ring-agency-primary/20">
                                <span class="block font-heading text-lg font-extrabold text-agency-dark">Sifalopay checkout</span>
                                <span class="mt-2 block text-sm leading-6 text-agency-gray">Create your order and continue immediately to secure hosted payment.</span>
                            </span>
                        </label>
                    </div>
                    @error('payment_method')
                        <p class="mt-2 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">Please check your details and try again.</div>
                @endif
                <x-button type="submit" class="mt-5 w-full">Continue</x-button>
            </form>
        </div>
    </x-section>
</x-layout>
