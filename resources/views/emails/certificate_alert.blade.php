<div style="font-family: sans-serif; color: #333;">
    <h2>Aviso de Vencimento de Certificado</h2>
    <p>Olá, <strong>{{ $certificate->client->name }}</strong>.</p>
    <p>Informamos que seu certificado digital <strong>{{ $certificate->name }}</strong> vencerá em
        <strong>{{ $days }} dias</strong> ({{ $certificate->expires_at->format('d/m/Y') }}).</p>

    <p>Para que o escritório saiba que você recebeu este aviso, por favor clique no botão abaixo:</p>

    <div style="margin-top: 25px;">
        <a href="{{ route('certificates.public.view', $certificate->id) }}"
            style="background-color: #4f46e5; color: white; padding: 12px 20px; text-decoration: none; border-radius: 8px; font-weight: bold;">
            Confirmar Recebimento deste Aviso
        </a>
    </div>

    <p style="margin-top: 30px; font-size: 12px; color: #666;">Este é um e-mail automático enviado por seu contador.</p>
</div>
