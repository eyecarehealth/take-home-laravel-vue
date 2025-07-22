<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            padding: 24px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #f2f2f2;
            text-align: left;
        }

        .lat-col {
            width: 15%;
            text-align: center;
        }
        span {
            font-size:10px;
            margin-top:3px;
        }
    </style>
</head>

<body>

    <h2>Solicitação de Exames</h2>

    <div class="info">
        <p><strong>Realizado por:</strong> {{ $doctor }}</p>
        <p><strong>Paciente:</strong> {{ $patient }}</p>
        <p><strong>CPF:</strong> {{ $cpf }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Exame</th>
                <th class="lat-col">Lat.</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($exams as $exam)
                <tr>
                    <td>
                        {{ $exam['name'] ?? '' }}
                        <br>
                        <span>{{ $exam['comment'] }}</span>
                    </td>
                    <td class="lat-col">{{ $exam['laterality_label'] ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- @if (!empty($block['observation']))
        <div style="margin-top: 15px; font-weight: bold;">Observação:</div>
        <div style="margin-bottom: 20px;">{{ nl2br(e($block['observation'])) }}</div>
    @endif --}}

</body>

</html>
