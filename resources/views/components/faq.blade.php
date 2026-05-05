@props(['faq'])

<details class="rounded-2xl border border-agency-border bg-white p-5">
    <summary class="cursor-pointer list-none rounded-lg font-bold outline-none marker:hidden focus:ring-2 focus:ring-agency-primary focus:ring-offset-2">{{ $faq->question }}</summary>
    <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $faq->answer }}</p>
</details>
