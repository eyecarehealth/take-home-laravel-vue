<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Solicitação de Exames</title>
    <style>
        body {
            font-family: sans-serif
        }

        .page-break {
            page-break-after: always
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2
        }

        .header {
            text-align: center;
            margin-bottom: 30px
        }
    </style>
</head>

<body>
    @php
        $totalGroups = $groupedExams->count();
        $currentIndex = 0;
    @endphp

    @foreach ($groupedExams as $groupName => $exams)
        @php $currentIndex++; @endphp

        <div class="header">
            <h2>Solicitação de Exames</h2>
            <p><strong>Grupo:</strong> {{ $groupName }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Exame</th>
                    <th>Lateralidade</th>
                    <th>Observações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($exams as $exam)
                    <tr>
                        <td>{{ $exam->name }}</td>
                        <td>{{ $exam->laterality ?? '-' }}</td>
                        <td>{{ $exam->comment }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($totalGroups > 1 && $currentIndex < $totalGroups)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>

</html>
