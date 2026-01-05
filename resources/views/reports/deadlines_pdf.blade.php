<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Relatório de Vencimentos</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .office-name {
            font-size: 18px;
            font-weight: bold;
            color: #4f46e5;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f3f4f6;
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            text-transform: uppercase;
            font-size: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        .atrasado {
            background: #fee2e2;
            color: #991b1b;
        }

        .hoje {
            background: #ffedd5;
            color: #9a3412;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="office-name">{{ $office->name }}</div>
        <div>Relatório de Vencimentos e Urgências - Gerado em {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Obrigação</th>
                <th>Vencimento</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($deadlines as $d)
                @php
                    $diff = now()->startOfDay()->diffInDays($d->due_date, false);
                    $statusText = $diff < 0 ? 'Atrasado' : ($diff == 0 ? 'Vence Hoje' : 'Em dia');
                    $class = $diff < 0 ? 'atrasado' : ($diff == 0 ? 'hoje' : '');
                @endphp
                <tr>
                    <td><strong>{{ $d->client->name }}</strong></td>
                    <td>{{ $d->title ?? ($d->type ?? 'Obrigação não especificada') }}</td>
                    <td>{{ \Carbon\Carbon::parse($d->due_date)->format('d/m/Y') }}</td>
                    <td><span class="badge {{ $class }}">{{ $statusText }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Gerado automaticamente pelo Sistema Vencify - v1.0
    </div>
</body>

</html>
