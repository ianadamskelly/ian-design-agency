@props([
    'action' => null,
    'submitLabel' => 'Send Project Enquiry',
    'showBudget' => false,
    'slotsByDate' => collect(),
])

<form method="post" action="{{ $action ?: route('contact.store') }}" data-event="{{ $showBudget ? 'book_call_submit' : 'contact_form_submit' }}" class="rounded-[20px] border border-agency-border bg-white p-6 shadow-agency-soft">
    @csrf
    <x-honeypot />
    <div class="grid gap-4 sm:grid-cols-2">
        <x-input label="Name" name="name" value="{{ old('name') }}" required />
        <x-input label="Email" name="email" type="email" value="{{ old('email') }}" required />
        <x-input label="WhatsApp" name="phone" value="{{ old('phone') }}" required />
        <x-input label="Organization" name="organization_name" value="{{ old('organization_name') }}" />
        <x-select label="Organization Type" name="organization_type" :options="[
            '' => 'Choose one',
            'school' => 'School',
            'business' => 'Business',
            'ngo' => 'NGO',
            'individual' => 'Individual',
        ]" />
        <x-select label="Service Interest" name="service_interest" :options="[
            '' => 'Choose one',
            'branding' => 'Branding',
            'website' => 'Website',
            'school-marketing' => 'School Marketing',
            'social-media' => 'Social Media',
            'ai-systems' => 'AI Systems',
        ]" />
        @if ($showBudget)
            <x-select label="Budget Range" name="budget_range" :options="[
                '' => 'Choose one',
                'not_sure' => 'Not sure yet',
                'under_500' => 'Under $500',
                '500_1500' => '$500 - $1,500',
                '1500_5000' => '$1,500 - $5,000',
                '5000_plus' => '$5,000+',
            ]" required />
            <x-select label="Timeline" name="timeline" :options="[
                '' => 'Choose one',
                'urgent' => 'Urgent',
                'this_month' => 'This month',
                '1_3_months' => '1-3 months',
                'later' => 'Later',
            ]" required />
            <div class="sm:col-span-2">
                <p class="text-sm font-semibold text-agency-dark">Choose a call time</p>
                @error('scheduled_at')
                    <p class="mt-2 text-xs font-semibold text-red-700">{{ $message }}</p>
                @enderror

                @if ($slotsByDate->isNotEmpty())
                    <div class="mt-3 grid gap-4">
                        @foreach ($slotsByDate as $date => $slots)
                            <fieldset class="rounded-2xl border border-agency-border p-4">
                                <legend class="px-2 text-sm font-bold text-agency-dark">{{ $date }}</legend>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($slots as $slot)
                                        <label class="cursor-pointer">
                                            <input
                                                type="radio"
                                                name="scheduled_at"
                                                value="{{ $slot['value'] }}"
                                                class="peer sr-only"
                                                @checked(old('scheduled_at') === $slot['value'])
                                                required
                                            >
                                            <span class="inline-flex rounded-full border border-agency-border px-4 py-2 text-sm font-bold text-agency-gray transition peer-checked:border-agency-primary peer-checked:bg-agency-primary peer-checked:text-white">
                                                {{ $slot['time_label'] }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                    </div>
                @else
                    <div class="mt-3 rounded-2xl border border-agency-border bg-agency-cream p-4 text-sm leading-6 text-agency-gray">
                        No public call slots are available right now. Send the request and we will propose the nearest open times.
                    </div>
                @endif
            </div>
        @endif
        <x-textarea label="Project Details" name="message" class="sm:col-span-2" />
    </div>
    @if ($errors->any())
        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            Please check the highlighted details and try again.
        </div>
    @endif
    <x-button type="submit" class="mt-5 w-full">{{ $submitLabel }}</x-button>
</form>
