<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Solicitação de Exames Médicos</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        h1, h2, h3 { margin: 0; padding: 0; }
        .header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; }
        .header h1 { font-size: 20px; font-weight: bold; }
        .info { margin-bottom: 20px; }
        .info div { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th, table td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        table th { background-color: #f5f5f5; }
        .group-title { font-weight: bold; margin-top: 15px; margin-bottom: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Solicitação de Exames Médicos</h1>
        <p>Data: {{ \Carbon\Carbon::parse($request->request_date)->format('d/m/Y') }}</p>
    </div>

    <div class="info">
        <div><strong>Paciente:</strong> {{ $request->patient->name ?? 'Não informado' }}</div>
        <div><strong>Médico:</strong> {{ $request->doctor->name ?? 'Não informado' }}</div>
    </div>

    @foreach($groups as $groupName => $items)
        <div class="group-title">Grupo: {{ $groupName }}</div>
        <table>
            <thead>
                <tr>
                    <th>Exame</th>
                    <th>Código</th>
                    <th>Lateralidade</th>
                    <th>Comentário</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item->exam->name ?? '-' }}</td>
                        <td>{{ $item->exam->code ?? '-' }}</td>
                        <td>{{ $item->laterality ?? '-' }}</td>
                        <td>{{ $item->comment ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

</body>
</html>
