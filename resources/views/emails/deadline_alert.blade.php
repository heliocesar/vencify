@component('mail::message')
# Alerta de Vencimento

Olá, você tem um vencimento próximo:

- **Cliente:** {{ $deadline->client->name }}
- **Tipo:** {{ $deadline->type }}
- **Data de vencimento:** {{ \Carbon\Carbon::parse($deadline->due_date)->format('d/m/Y') }}

@component('mail::button', ['url' => route('dashboard')])
Ver Dashboard
@endcomponent

Obrigado,<br>
{{ config('app.name') }}
@endcomponent
