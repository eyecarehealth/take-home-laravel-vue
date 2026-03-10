<h1>Pedido de Exame</h1>

<p>Paciente: {{ $examOrder->patient_name }}</p>
<p>Médico: {{ $examOrder->doctor_name }}</p>
<p>Indicação: {{ $examOrder->observations }}</p>
<h2>Exames</h2>

@foreach($groups as $groupName => $exams)

    <h3>{{ $groupName }}</h3>

    @foreach($exams as $exam)
        <p>
            {{ $exam->name }} - lateralidade: {{ $exam->laterality }}
        </p>
    @endforeach

    @if(!$loop->last)
        <div style="page-break-after: always;"></div>
    @endif

@endforeach