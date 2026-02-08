<div style="font-family: sans-serif; color: #333;">
    <h2>Nota Fiscal Emitida</h2>
    <p>Olá, <strong>{{ $invoice->client->name }}</strong>.</p>
    <p>Segue em anexo a nota fiscal <strong>{{ $invoice->number }}</strong> emitida em
        <strong>{{ $invoice->issued_at->format('d/m/Y') }}</strong>.</p>

    @if ($invoice->access_key)
        <p>Chave de acesso: <strong>{{ $invoice->access_key }}</strong></p>
    @endif

    <p>Em caso de dúvidas, responda este e-mail.</p>
    <p style="margin-top: 30px; font-size: 12px; color: #666;">Mensagem automática enviada pelo Vencify.</p>
</div>
