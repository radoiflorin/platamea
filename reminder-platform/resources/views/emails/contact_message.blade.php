@component('mail::message')
# Mesaj nou din formularul de contact

**Nume:** {{ $data['name'] }}  
**Email:** {{ $data['email'] }}

**Mesaj:**

{{ $data['message'] }}

@endcomponent
