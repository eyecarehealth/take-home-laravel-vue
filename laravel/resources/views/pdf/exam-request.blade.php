<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Solicitação de Exames</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            font-size: 12px;
        }

        .page {
            padding: 24px 32px;
        }

        .page-break {
            page-break-after: always;
        }

        .header {
            border-bottom: 1px solid #999;
            margin-bottom: 16px;
            padding-bottom: 12px;
        }

        .header h1 {
            margin: 0 0 8px 0;
            font-size: 18px;
        }

        .meta {
            display: flex;
            justify-content: space-between;
        }

        .meta div {
            width: 48%;
        }

        .group-title {
            margin: 12px 0;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .package {
            margin-bottom: 16px;
        }

        .package-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        .observations {
            margin-top: 16px;
            padding: 12px;
            border: 1px dashed #999;
        }

        .footer {
            margin-top: 32px;
            font-size: 11px;
            color: #666;
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>
@foreach($groups as $group)
    <div class="page">
        <div class="header">
            <h1>Solicitação de Exames</h1>
            <div class="meta">
                <div>
                    <strong>Paciente:</strong> {{ $request['patient_name'] }}<br>
                    @if($request['patient_document'])
                        <strong>Documento:</strong> {{ $request['patient_document'] }}<br>
                    @endif
                    <strong>Solicitação:</strong> {{ \Carbon\Carbon::parse($request['requested_at'])->format('d/m/Y H:i') }}
                </div>
                <div>
                    <strong>Médico:</strong> {{ $request['doctor_name'] }}<br>
                    @if($request['doctor_document'])
                        <strong>Registro:</strong> {{ $request['doctor_document'] }}<br>
                    @endif
                    <strong>Grupo:</strong> {{ $group['group'] }}
                </div>
            </div>
        </div>

        @foreach($group['packages'] as $package)
            <div class="package">
                <div class="package-title">{{ $package['name'] }}</div>
                <table>
                    <thead>
                    <tr>
                        <th>Exame</th>
                        <th>Lateralidade</th>
                        <th>Observações</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($package['items'] as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['laterality'] ?? '-' }}</td>
                            <td>{{ $item['comment'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach

        @if($request['observations'])
            <div class="observations">
                <strong>Observações gerais:</strong><br>
                {!! nl2br(e($request['observations'])) !!}
            </div>
        @endif

        <div class="footer">
            <span>Página {{ $group['page'] }}</span>
            <span>Gerado em {{ now()->format('d/m/Y H:i') }}</span>
        </div>
    </div>
    @if(!$loop->last)
        <div class="page-break"></div>
    @endif
@endforeach
</body>
</html>

