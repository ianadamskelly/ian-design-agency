<x-mail::message>
# CRM follow-ups due

These leads need attention now.

@foreach ($leads as $lead)
## {{ $lead->name }}

**Status:** {{ \App\Models\Lead::STATUSES[$lead->status] ?? $lead->status }}

**Priority:** {{ ucfirst($lead->priority) }}

**Due:** {{ $lead->follow_up_at?->format('M j, Y g:i A') }}

**Channel:** {{ $lead->follow_up_channel ?: 'Not set' }}

{{ $lead->follow_up_reason ?: 'No follow-up reason added.' }}

<x-mail::button :url="url('/admin/leads/'.$lead->id.'/edit')">
Open Lead
</x-mail::button>
@endforeach

</x-mail::message>
