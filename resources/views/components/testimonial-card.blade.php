@props(['testimonial'])

<x-card>
    <p class="text-base leading-7 text-agency-gray">“{{ $testimonial->quote }}”</p>
    <div class="mt-5 border-t border-agency-border pt-5">
        <p class="font-bold">{{ $testimonial->name }}</p>
        <p class="text-sm text-agency-gray">{{ collect([$testimonial->role, $testimonial->organization])->filter()->join(', ') }}</p>
    </div>
</x-card>
