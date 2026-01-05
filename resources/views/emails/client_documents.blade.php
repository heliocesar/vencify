@component('mail::message')
    # Documentos Recebidos

    Olá,

    Você está recebendo os documentos digitalizados referentes ao cliente **{{ $client->name }}**.

    **Detalhes do Cliente:**
    - **Nome:** {{ $client->name }}
    - **CPF/CNPJ:** {{ $client->formatted_document }}
    - **Data do Envio:** {{ now()->format('d/m/Y H:i') }}

    Os arquivos foram anexados a este e-mail para sua conferência no escritório.

    @component('mail::button', ['url' => config('app.url')])
        Acessar Painel do Sistema
    @endcomponent

    Atenciosamente,<br>
    {{ config('app.name') }}
@endcomponent
