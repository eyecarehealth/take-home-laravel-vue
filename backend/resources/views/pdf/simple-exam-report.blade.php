<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Solicitação de Exames - Eyecare Health</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 20px;
        }
        
        .header {
            background-color: #1e40af;
            color: white;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }
        
        .clinic-name {
            font-size: 14px;
            margin-top: 5px;
        }
        
        .patient-section {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .patient-section h2 {
            color: #1e40af;
            font-size: 14px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .info-row {
            margin-bottom: 5px;
        }
        
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 100px;
        }
        
        .exam-section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        
        .group-header {
            background-color: #1e40af;
            color: white;
            padding: 10px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .exam-item {
            border: 1px solid #e2e8f0;
            padding: 10px;
            margin-bottom: 10px;
            background-color: white;
        }
        
        .exam-name {
            font-size: 13px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        
        .exam-laterality {
            background-color: #059669;
            color: white;
            padding: 2px 6px;
            font-size: 10px;
            border-radius: 3px;
            margin-left: 10px;
        }
        
        .exam-comment {
            color: #6b7280;
            font-style: italic;
            margin-top: 5px;
            font-size: 11px;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
        
        .signature-section {
            margin-top: 30px;
            width: 100%;
        }
        
        .signature-row {
            width: 100%;
            margin-bottom: 50px;
        }
        
        .signature-box {
            display: inline-block;
            width: 48%;
            text-align: center;
        }
        
        .signature-line {
            border-bottom: 1px solid #333;
            margin-bottom: 5px;
            height: 30px;
        }
        
        .signature-label {
            font-size: 10px;
            color: #6b7280;
            font-weight: bold;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .eyecare-logo {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="eyecare-logo">EYECARE HEALTH</div>
        <h1>SOLICITAÇÃO DE EXAMES OFTALMOLÓGICOS</h1>
        <div class="clinic-name">Centro de Excelência em Oftalmologia</div>
    </div>

    <div class="patient-section">
        <h2>Informações do Paciente e Médico Responsável</h2>
        <div class="info-row">
            <span class="info-label">Paciente:</span>
            <span>{{ $patient_name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Médico:</span>
            <span>{{ $doctor_name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">CRM:</span>
            <span>{{ $doctor_crm }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Data:</span>
            <span>{{ $date }}</span>
        </div>
    </div>

    {{-- Debug information (remove in production) --}}
    @if(config('app.debug'))
        <div style="font-size: 8px; color: #666; padding: 5px; border: 1px dashed #ccc; margin-bottom: 10px;">
            Debug: {{ count($examsByGroup) }} groups found. Single PDF: {{ $is_single_pdf ? 'Yes' : 'No' }}
        </div>
    @endif

    @if($examsByGroup && count($examsByGroup) > 0)
        @if($is_single_pdf)
            {{-- Single PDF with all groups --}}
            @foreach($examsByGroup as $groupName => $exams)
                <div class="exam-section {{ !$loop->first ? 'page-break' : '' }}">
                    <div class="group-header">
                        {{ $groupName ?? 'Sem Grupo' }}
                        @if($examsByGroup->count() > 1)
                            <span style="float: right; font-weight: normal; font-size: 11px;">
                                Página {{ $loop->iteration }} de {{ $examsByGroup->count() }}
                            </span>
                        @endif
                    </div>
                    
                    @if($exams && count($exams) > 0)
                        @foreach($exams as $exam)
                            <div class="exam-item">
                                <div class="exam-name">
                                    {{ $exam->name ?? 'Nome não informado' }}
                                    @if($exam->laterality)
                                        <span class="exam-laterality">{{ $exam->laterality }}</span>
                                    @endif
                                </div>
                                @if($exam->comment)
                                    <div class="exam-comment">{{ $exam->comment }}</div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="exam-item">
                            <div style="font-style: italic; color: #666;">Nenhum exame encontrado neste grupo</div>
                        </div>
                    @endif
                </div>
            @endforeach
        @else
            {{-- Single group PDF --}}
            @foreach($examsByGroup as $groupName => $exams)
                <div class="exam-section">
                    <div class="group-header">
                        {{ $groupName ?? 'Sem Grupo' }}
                    </div>
                    
                    @if($exams && count($exams) > 0)
                        @foreach($exams as $exam)
                            <div class="exam-item">
                                <div class="exam-name">
                                    {{ $exam->name ?? 'Nome não informado' }}
                                    @if($exam->laterality)
                                        <span class="exam-laterality">{{ $exam->laterality }}</span>
                                    @endif
                                </div>
                                @if($exam->comment)
                                    <div class="exam-comment">{{ $exam->comment }}</div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="exam-item">
                            <div style="font-style: italic; color: #666;">Nenhum exame encontrado neste grupo</div>
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    @else
        {{-- Fallback when no exams are found --}}
        <div class="exam-section">
            <div class="group-header">
                ATENÇÃO: Nenhum Exame Encontrado
            </div>
            <div class="exam-item">
                <div style="color: #e53e3e; font-weight: bold;">
                    Nenhum exame foi encontrado para gerar este relatório.
                </div>
                <div style="font-size: 11px; color: #666; margin-top: 5px;">
                    Verifique se os exames selecionados existem e se não houve erro na solicitação.
                </div>
            </div>
        </div>
    @endif

    <div class="signature-section">
        <div class="signature-row">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">ASSINATURA DO MÉDICO RESPONSÁVEL</div>
            </div>
            <div class="signature-box" style="float: right;">
                <div class="signature-line"></div>
                <div class="signature-label">DATA: ___/___/______</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p><strong>EYECARE HEALTH</strong> - Centro de Excelência em Oftalmologia</p>
        <p>Este documento foi gerado automaticamente em {{ now()->format('d/m/Y \à\s H:i:s') }}</p>
        <p>Documento controlado eletronicamente - Verificar autenticidade</p>
    </div>
</body>
</html>