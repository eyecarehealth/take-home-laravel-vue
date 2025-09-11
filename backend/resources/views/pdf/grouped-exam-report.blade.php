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
        
        .group-section {
            margin-bottom: 25px;
            page-break-inside: avoid;
            border: 3px solid #1e40af;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .group-header {
            background-color: #1e40af;
            color: white;
            padding: 15px 20px;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 0;
            text-align: center;
        }
        
        .group-content {
            padding: 0;
            background-color: white;
        }
        
        .package-section {
            margin: 0;
            border: none;
            border-bottom: 2px solid #1e40af;
            border-radius: 0;
            overflow: hidden;
        }
        
        .package-section:last-child {
            border-bottom: none;
        }
        
        .package-header {
            background-color: #305bf2;
            color: white;
            padding: 12px 15px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 0;
        }
        
        .package-content {
            padding: 15px;
            background-color: #f8fafc;
        }
        
        .individual-exams-section {
            margin: 0;
            border: none;
            border-bottom: 2px solid #1e40af;
            border-radius: 0;
            overflow: hidden;
        }
        
        .individual-header {
            background-color: #059669;
            color: white;
            padding: 12px 15px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 0;
        }
        
        .individual-content {
            padding: 15px;
            background-color: white;
        }
        
        .exam-item {
            border: 1px solid #e2e8f0;
            padding: 10px;
            margin-bottom: 10px;
            background-color: white;
            border-radius: 4px;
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
        
        .package-observations {
            background-color: #fffbeb;
            border: 1px solid #f59e0b;
            border-radius: 4px;
            padding: 10px;
            margin-top: 10px;
            font-size: 11px;
            color: #92400e;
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
        
        .no-content {
            text-align: center;
            color: #6b7280;
            font-style: italic;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="eyecare-logo">EYECARE HEALTH</div>
        <h1>SOLICITAÇÃO DE EXAMES OFTALMOLÓGICOS</h1>
        @if(isset($pdf_title))
            <div style="font-size: 14px; margin-top: 8px; font-weight: bold;">{{ $pdf_title }}</div>
        @endif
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

    {{-- Loop through each impression group --}}
    @if($groups_data && $groups_data->count() > 0)
        @if(isset($is_package) && $is_package)
            {{-- Package PDF: Show package info and observations --}}
            @if(isset($package_info))
                <div style="background-color: #f0f9ff; border: 1px solid #0ea5e9; border-radius: 6px; padding: 12px; margin-bottom: 20px;">
                    <div style="font-weight: bold; color: #0c4a6e; margin-bottom: 5px;">Informações do Pacote:</div>
                    <div><strong>Nome:</strong> {{ $package_info['name'] ?? 'Sem nome' }}</div>
                    @if($package_info['observations'] ?? false)
                        <div style="margin-top: 8px;"><strong>Observações:</strong> {{ $package_info['observations'] }}</div>
                    @endif
                </div>
            @endif
        @endif

        @foreach($groups_data as $groupName => $groupExams)
            <div class="group-section {{ !$loop->first ? 'page-break' : '' }}">
                <div class="group-header">
                    GRUPO DE IMPRESSÃO: {{ strtoupper($groupName) }}
                    @if($groups_data->count() > 1)
                        <span style="float: right; font-weight: normal; font-size: 12px;">
                            {{ $loop->iteration }} de {{ $groups_data->count() }}
                        </span>
                    @endif
                </div>
                <div class="group-content">
                    
                    {{-- Show exams for this group --}}
                    <div class="individual-content">
                        @if($groupExams && $groupExams->count() > 0)
                            @foreach($groupExams as $exam)
                                <div class="exam-item">
                                    <div class="exam-name">
                                        {{ $exam['name'] ?? 'Nome não informado' }}
                                        @if($exam['laterality'] ?? false)
                                            <span class="exam-laterality">{{ $exam['laterality'] }}</span>
                                        @endif
                                    </div>
                                    @if($exam['comment'] ?? false)
                                        <div class="exam-comment">{{ $exam['comment'] }}</div>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <div class="no-content">
                                Nenhum exame encontrado para o grupo "{{ $groupName }}"
                            </div>
                        @endif
                    </div>
                    
                </div>
            </div>
        @endforeach
    @else
        {{-- Fallback when no content --}}
        <div class="group-section">
            <div class="group-header" style="background-color: #dc2626;">
                ATENÇÃO: Nenhum Exame Encontrado
            </div>
            <div class="group-content">
                <div class="no-content">
                    <div style="color: #dc2626; font-weight: bold;">
                        Nenhum exame foi encontrado para gerar este relatório.
                    </div>
                    <div style="font-size: 11px; color: #666; margin-top: 5px;">
                        Verifique se os exames e pacotes selecionados existem e se não houve erro na solicitação.
                    </div>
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