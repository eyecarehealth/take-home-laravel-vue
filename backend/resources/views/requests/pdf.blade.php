<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PDF de Solicitação</title>
</head>
<body>

<h1>Solicitação de Exames</h1>

<p><strong>Data:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>

@foreach ($packages as $package)
    <h2>{{ $package['name'] }} ({{ $package['group'] }})</h2>

    <ul>
    @foreach ($package['exams'] as $exam)
        <li>
            <strong>{{ $exam['name'] }}</strong> — {{ $exam['laterality'] }}
            @if (!empty($exam['comment']))
                <br>Observação: {{ $exam['comment'] }}
            @endif
        </li>
    @endforeach
    </ul>

    <hr>
@endforeach

</body>
</html>
