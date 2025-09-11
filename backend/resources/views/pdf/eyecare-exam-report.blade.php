<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Solicitação de Exames - Eyecare Health</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #333;
            background: white;
        }
        
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 25px;
            text-align: center;
            margin-bottom: 25px;
        }
        
        .header h1 {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        
        .header .clinic-name {
            font-size: 16px;
            font-weight: 300;
            opacity: 0.9;
        }
        
        .header .subtitle {
            font-size: 12px;
            margin-top: 8px;
            opacity: 0.8;
        }
        
        .patient-section {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .patient-section h2 {
            color: #1e40af;
            font-size: 14px;
            margin-bottom: 15px;
            font-weight: bold;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 5px;
        }
        
        .info-grid {
            display: table;
            width: 100%;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            font-weight: bold;
            color: #475569;
            width: 100px;
            padding: 4px 0;
            vertical-align: top;
        }
        
        .info-value {
            display: table-cell;
            padding: 4px 0;
            padding-left: 15px;
            color: #1f2937;
        }
        
        .exam-section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        
        .group-header {
            background: #1e40af;
            color: white;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        
        .exam-item {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .exam-name {
            font-size: 13px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 8px;
        }
        
        .exam-laterality {
            display: inline-block;
            background: #059669;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 500;
            margin-left: 10px;
        }
        
        .exam-comment {
            color: #6b7280;
            font-style: italic;
            margin-top: 5px;
            line-height: 1.4;
        }
        
        .signature-section {
            margin-top: 40px;
            display: table;
            width: 100%;
        }
        
        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 0 20px;
        }
        
        .signature-line {
            border-bottom: 1px solid #374151;
            height: 40px;
            margin-bottom: 8px;
        }
        
        .signature-label {
            font-size: 10px;
            color: #6b7280;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 9px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .eyecare-logo {
            font-size: 18px;
            font-weight: 300;
            margin-bottom: 5px;
            letter-spacing: 2px;
        }
        
        @media print {
            body { margin: 0; }
            .header { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="eyecare-logo">EYECARE HEALTH</div>
        <h1>SOLICITAÇÃO DE EXAMES OFTALMOLÓGICOS</h1>
        <div class="subtitle">Centro de Excelência em Oftalmologia</div>
    </div>

    <div class="patient-section">
        <h2>Informações do Paciente e Médico Responsável</h2>
        <div class="info-grid">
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
    </div>

    @if($is_single_pdf)
        {{-- Single PDF with all groups --}}
        @foreach($examsByGroup as $groupName => $exams)
            <div class="exam-section {{ !$loop->first ? 'page-break' : '' }}">
                <div class="group-header">
                    {{ $groupName }}
                    @if($examsByGroup->count() > 1)
                        <span style="float: right; font-weight: normal; font-size: 11px;">
                            Página {{ $loop->iteration }} de {{ $examsByGroup->count() }}
                        </span>
                    @endif
                </div>
                
                @foreach($exams as $exam)
                    <div class="exam-item">
                        <div class="exam-name">
                            {{ $exam->name }}
                            @if($exam->laterality)
                                <span class="exam-laterality">{{ $exam->laterality }}</span>
                            @endif
                        </div>
                        @if($exam->comment)
                            <div class="exam-comment">{{ $exam->comment }}</div>
                        @endif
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
                        <div class="exam-name">
                            {{ $exam->name }}
                            @if($exam->laterality)
                                <span class="exam-laterality">{{ $exam->laterality }}</span>
                            @endif
                        </div>
                        @if($exam->comment)
                            <div class="exam-comment">{{ $exam->comment }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-label">ASSINATURA DO MÉDICO RESPONSÁVEL</div>
        </div>
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-label">DATA: ___/___/______</div>
        </div>
    </div>

    <div class="footer">
        <p><strong>EYECARE HEALTH</strong> - Centro de Excelência em Oftalmologia</p>
        <p>Este documento foi gerado automaticamente em {{ now()->format('d/m/Y \à\s H:i:s') }}</p>
        <p>Documento controlado eletronicamente - Verificar autenticidade</p>
    </div>
</body>
</html>