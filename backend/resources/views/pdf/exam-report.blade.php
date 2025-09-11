<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Solicitação de Exames</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            margin: 0 0 10px 0;
            font-size: 24px;
            color: #2c5aa0;
        }
        
        .header .subtitle {
            font-size: 14px;
            color: #666;
        }
        
        .patient-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        
        .patient-info h2 {
            margin: 0 0 15px 0;
            font-size: 16px;
            color: #2c5aa0;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 5px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            width: 120px;
            color: #495057;
        }
        
        .info-value {
            flex: 1;
        }
        
        .exam-section {
            margin-bottom: 40px;
            page-break-inside: avoid;
        }
        
        .group-header {
            background-color: #2c5aa0;
            color: white;
            padding: 10px 15px;
            margin: 0 0 15px 0;
            font-size: 14px;
            font-weight: bold;
        }
        
        .exam-item {
            border: 1px solid #dee2e6;
            border-radius: 3px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fff;
        }
        
        .exam-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        
        .exam-name {
            font-weight: bold;
            font-size: 14px;
            color: #2c5aa0;
        }
        
        .exam-laterality {
            background-color: #28a745;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 500;
        }
        
        .exam-comment {
            color: #6c757d;
            font-style: italic;
            margin-top: 5px;
        }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
            padding-top: 20px;
        }
        
        .signature-section {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
        }
        
        .signature-line {
            border-bottom: 1px solid #333;
            margin-bottom: 5px;
            height: 50px;
        }
        
        .signature-label {
            font-size: 10px;
            color: #666;
        }

        /* Page break styles for multiple groups */
        .page-break {
            page-break-before: always;
        }

        @media print {
            body {
                margin: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SOLICITAÇÃO DE EXAMES OFTALMOLÓGICOS</h1>
        <div class="subtitle">Sistema de Gestão de Exames</div>
    </div>

    <div class="patient-info">
        <h2>Informações do Paciente e Médico</h2>
        <div class="info-row">
            <div class="info-label">Paciente:</div>
            <div class="info-value">{{ $patient_name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Médico:</div>
            <div class="info-value">{{ $doctor_name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">CRM:</div>
            <div class="info-value">{{ $doctor_crm }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Data:</div>
            <div class="info-value">{{ $date }}</div>
        </div>
    </div>

    @if($is_single_pdf)
        {{-- Single PDF with all groups --}}
        @foreach($examsByGroup as $groupName => $exams)
            <div class="exam-section {{ !$loop->first ? 'page-break' : '' }}">
                <div class="group-header">
                    {{ $groupName }}
                    @if($examsByGroup->count() > 1)
                        <span style="float: right; font-size: 12px;">
                            Grupo {{ $loop->iteration }} de {{ $examsByGroup->count() }}
                        </span>
                    @endif
                </div>
                
                @foreach($exams as $exam)
                    <div class="exam-item">
                        <div class="exam-header">
                            <div class="exam-name">{{ $exam->name }}</div>
                            @if($exam->laterality)
                                <div class="exam-laterality">{{ $exam->laterality }}</div>
                            @endif
                        </div>
                        <div class="exam-comment">{{ $exam->comment }}</div>
                    </div>
                @endforeach
            </div>
        @endforeach
    @else
        {{-- Single group PDF --}}
        @foreach($examsByGroup as $groupName => $exams)
            <div class="exam-section">
                <div class="group-header">
                    {{ $groupName }}
                </div>
                
                @foreach($exams as $exam)
                    <div class="exam-item">
                        <div class="exam-header">
                            <div class="exam-name">{{ $exam->name }}</div>
                            @if($exam->laterality)
                                <div class="exam-laterality">{{ $exam->laterality }}</div>
                            @endif
                        </div>
                        <div class="exam-comment">{{ $exam->comment }}</div>
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-label">Assinatura do Médico</div>
        </div>
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-label">Data</div>
        </div>
    </div>

    <div class="footer">
        <p>Este documento foi gerado automaticamente pelo Sistema de Gestão de Exames Oftalmológicos</p>
        <p>Data de impressão: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>