<x-mail::message>
# New {{ str_replace('_', ' ', $formName) }} lead

**Name:** {{ $lead->name }}

**Email:** {{ $lead->email ?: 'Not provided' }}

**Phone:** {{ $lead->phone ?: 'Not provided' }}

**Organization:** {{ $lead->organization_name ?: 'Not provided' }}

**Interest:** {{ $lead->service_interest ?: 'Not specified' }}

**Source:** {{ $lead->source ?: 'Unknown' }}

@if ($lead->message)
**Message**

{{ $lead->message }}
@endif

<x-mail::button :url="url('/admin/leads/'.$lead->id.'/edit')">
Review Lead
</x-mail::button>
</x-mail::message>
