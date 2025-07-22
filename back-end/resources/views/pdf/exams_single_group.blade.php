<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 24px;
        }

        h2 {
            text-align: center;
            font-size: 20px;
            margin: 0 0 20px 0;
        }

        .info {
            margin-bottom: 24px;
            line-height: 1.4;
        }

        .info p {
            margin: 0 0 4px 0;
        }

        .block-section {
            margin-bottom: 24px;
        }

        .block-label {
            font-weight: bold;
            margin: 0 0 6px 0;
        }

        table.exam-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        table.exam-table th,
        table.exam-table td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 12px;
        }

        table.exam-table th {
            background: #f2f2f2;
            text-align: left;
        }

        .lat-col {
            width: 20%;
            text-align: center;
        }

        span {
            font-size: 10px;
            margin-top: 3px;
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

    @foreach ($blocks as $idx => $block)
        <div class="block-section">
            <table class="exam-table">
                <thead>
                    <tr>
                        <th>Exame</th>
                        <th class="lat-col">Lat.</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($block['exams'] as $exam)
                        <tr>
                            <td>
                                {{ $exam['name'] ?? '' }}<br>
                                <span>{{ $exam['comment'] }}</span>
                            </td>
                            <td class="lat-col">{{ $exam['laterality_label'] ?? '' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="text-align:center; color:#666;">
                                Nenhum exame neste bloco
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- @if (!empty($block['observation']))
            <div style="margin-top: 15px; font-weight: bold;">Observação:</div>
            <div style="margin-bottom: 20px;">{{ nl2br(e($block['observation'])) }}</div>
        @endif --}}
    @endforeach

</body>

</html>
