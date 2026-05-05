<x-layout title="Order {{ $order->order_number }}">
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[900px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">{{ $order->payment_status === 'paid' ? 'Order confirmed' : 'Order created' }}</p>
            <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">
                {{ $order->payment_status === 'paid' ? 'Your order is ready to download.' : 'Your order is pending payment confirmation.' }}
            </h1>
            <p class="mt-5 text-lg leading-8 text-white/75">
                Order number: {{ $order->order_number }}
                @if ($order->payment_status === 'paid')
                    <span class="mt-2 block text-agency-primary">A copy of your download links has also been sent to your email.</span>
                @endif
            </p>
        </div>
    </section>

    <x-section tone="cream">
        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-agency-border bg-white p-4 text-sm font-semibold text-agency-dark shadow-agency-soft">
                {{ session('status') }}
            </div>
        @endif

        @if ($order->payment_status === 'paid')
            <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                <x-card>
                    <h2 class="font-heading text-2xl font-extrabold">Download your order</h2>
                    @if ($order->downloads->isNotEmpty())
                        <div class="mt-5 grid gap-3">
                            @foreach ($order->downloads as $download)
                                <a href="{{ route('downloads.show', $download->token) }}" class="flex items-center justify-between gap-4 rounded-xl border border-agency-border bg-agency-cream px-4 py-3 font-semibold text-agency-dark transition hover:border-agency-primary hover:bg-white">
                                    <span>{{ $download->productFile?->file_name ?: 'Download file' }}</span>
                                    <span class="shrink-0 text-sm text-agency-primary">Download</span>
                                </a>
                            @endforeach
                        </div>
                        <p class="mt-4 text-sm leading-6 text-agency-gray">These links keep the existing download limits and counter active, so every successful download is still tracked.</p>
                    @else
                        <p class="mt-4 leading-7 text-agency-gray">Payment is confirmed. The product files are not attached yet, so we will email you as soon as they are ready.</p>
                    @endif
                </x-card>
                <x-card>
                    <h2 class="font-heading text-2xl font-extrabold">Customer</h2>
                    <p class="mt-4 text-agency-gray">{{ $order->customer?->name }}</p>
                    <p class="text-agency-gray">{{ $order->customer?->email }}</p>
                    <p class="mt-4 text-sm leading-6 text-agency-gray">Order number: <strong class="text-agency-dark">{{ $order->order_number }}</strong></p>
                    <x-button href="{{ route('products.index') }}" variant="secondary" class="mt-6">Back to Shop</x-button>
                </x-card>
            </div>
        @else
            <div class="grid gap-6 lg:grid-cols-[1fr_0.9fr]">
                <x-card>
                    <h2 class="font-heading text-2xl font-extrabold">Manual payment instructions</h2>
                    <p class="mt-4 leading-7 text-agency-gray">{{ $paymentInstructions }}</p>
                    <p class="mt-5 font-bold">Order total: {{ $order->currency }} {{ number_format((float) $order->total, 2) }}</p>
                    <form method="post" action="{{ route('checkout.sifalopay.start', $order) }}" class="mt-6">
                        @csrf
                        <x-button type="submit" class="w-full">{{ $order->payment_method === 'sifalopay' ? 'Retry Sifalopay Payment' : 'Switch to Sifalopay' }}</x-button>
                    </form>
                </x-card>
                <x-card>
                    <h2 class="font-heading text-2xl font-extrabold">Customer</h2>
                    <p class="mt-4 text-agency-gray">{{ $order->customer?->name }}</p>
                    <p class="text-agency-gray">{{ $order->customer?->email }}</p>
                    <p class="mt-4 text-sm leading-6 text-agency-gray">Order number: <strong class="text-agency-dark">{{ $order->order_number }}</strong></p>
                    <div class="mt-6 rounded-xl border border-agency-border bg-agency-cream p-3 text-sm font-semibold text-agency-dark" data-order-status-watch data-status-url="{{ route('checkout.status', $order) }}">
                        We are checking this order in the background. Once payment is confirmed, this page will refresh with your download links.
                    </div>
                    <x-button href="{{ route('products.index') }}" variant="secondary" class="mt-6">Back to Shop</x-button>
                </x-card>
            </div>

            <div class="mt-6 rounded-[20px] border border-agency-border bg-white p-6 shadow-agency-soft">
                <div class="grid gap-6 lg:grid-cols-[0.8fr_1.2fr]">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Manual confirmation</p>
                        <h2 class="mt-2 font-heading text-2xl font-extrabold">Upload payment proof</h2>
                        <p class="mt-3 text-sm leading-6 text-agency-gray">If you pay manually, upload a receipt or screenshot so the admin can confirm the order and release your downloads.</p>
                        @if ($order->payment_proof_path)
                            <p class="mt-4 rounded-xl bg-agency-cream p-3 text-sm font-semibold text-agency-dark">Proof received: {{ $order->payment_proof_original_name ?: 'uploaded file' }}</p>
                        @endif
                    </div>
                    <form method="post" action="{{ route('checkout.payment-proof', $order) }}" enctype="multipart/form-data" class="grid gap-4">
                        @csrf
                        <x-input label="Payment Reference" name="payment_reference" value="{{ old('payment_reference', $order->payment_reference) }}" required />
                        <x-input label="Payment Proof" name="payment_proof" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" required />
                        @if ($errors->any())
                            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">Please upload a valid image or PDF proof under 5MB.</div>
                        @endif
                        <x-button type="submit">Submit Payment Proof</x-button>
                    </form>
                </div>
            </div>
        @endif
    </x-section>

    @if ($order->payment_status !== 'paid')
        <script>
            (() => {
                const watcher = document.querySelector('[data-order-status-watch]');

                if (! watcher) {
                    return;
                }

                const poll = async () => {
                    try {
                        const response = await fetch(watcher.dataset.statusUrl, {
                            headers: {
                                Accept: 'application/json',
                            },
                        });
                        const data = await response.json();

                        if (data.is_paid) {
                            window.location.assign(data.redirect_url);
                        }
                    } catch (error) {
                        return;
                    }
                };

                setInterval(poll, 8000);
                setTimeout(poll, 1500);
            })();
        </script>
    @endif
</x-layout>
