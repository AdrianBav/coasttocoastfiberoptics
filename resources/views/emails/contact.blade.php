Name: {!! $contact['name'] !!}
Email: {!! $contact['email'] !!}
@if (! empty($contact['phone']))
Phone: {!! $contact['phone'] !!}
@endif

Message:
{!! $contact['message'] !!}
