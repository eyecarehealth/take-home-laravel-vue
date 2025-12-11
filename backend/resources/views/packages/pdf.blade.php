<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Solicitação de Exames</title>

    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h1 { text-align: center; margin-bottom: 20px; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 4px; }

        .package-title { font-size: 13px; font-weight: bold; margin-top: 18px; }
        .group-title { font-size: 14px; font-weight: bold; margin-top: 10px; }

        .page-break { page-break-after: always; }
    </style>
</head>

<body>

@foreach($groups as $groupName => $packages)
    <h1>Solicitação de Exames</h1>

    <p><strong>Data:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
    <p><strong>Grupo de impressão:</strong> {{ $groupName }}</p>

    @foreach($packages as $package)
        <div class="package-title">Pacote: {{ $package['name'] }}</div>

        <table>
            <thead>
                <tr>
                    <th>Exame</th>
                    <th>Lateralidade</th>
                    <th>Comentário</th>
                </tr>
            </thead>

            <tbody>
                @foreach($package['exams'] as $exam)
                    <tr>
                        <td>{{ $exam['name'] }}</td>
                        <td>{{ $exam['laterality'] }}</td>
                        <td>{{ $exam['comment'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <div class="page-break"></div>
@endforeach

</body>
</html>
