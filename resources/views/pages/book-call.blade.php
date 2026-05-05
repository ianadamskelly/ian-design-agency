<x-layout
    title="Book a Call"
    description="Request a strategy call for your brand, website, school marketing, content, or AI business system project."
>
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Strategy call</p>
            <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-5xl">Book a focused project conversation.</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/75">This is best when you already know you need help and want to clarify scope, timeline, budget, and next steps.</p>
        </div>
    </section>

    <x-section tone="cream">
        <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <h2 class="font-heading text-3xl font-extrabold">Good fit for the call</h2>
                <ul class="mt-6 grid gap-3 text-agency-gray">
                    <li class="rounded-2xl bg-white p-4 shadow-agency-soft">You need a brand, website, campaign, or workflow soon.</li>
                    <li class="rounded-2xl bg-white p-4 shadow-agency-soft">You want help choosing the right package or project scope.</li>
                    <li class="rounded-2xl bg-white p-4 shadow-agency-soft">You have a business, school, NGO, or launch idea that needs structure.</li>
                </ul>
            </div>
            <x-lead-form
                :action="route('book-call.store')"
                submit-label="Request Strategy Call"
                :slots-by-date="$slotsByDate"
                show-budget
            />
        </div>
    </x-section>
</x-layout>
