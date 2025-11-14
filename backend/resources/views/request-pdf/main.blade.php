<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1 { text-align:center; margin-bottom: 20px; }
        .header { margin-bottom:20px; }
        .box { border:1px solid #000; padding:10px; margin-bottom:15px; }
        .title { font-weight:bold; margin-bottom:5px; }
        table { width:100%; margin-bottom: 10px; }
        td { padding: 3px 0; }
        .wrapper-page { page-break-after: always; }
        .wrapper-page:last-child { page-break-after: avoid; }
    </style>
</head>
<body>
    @foreach ($groups as $group)
        <div class="wrapper-page">
            @include('request-pdf.header')
            @php($i = 1)
            @foreach ($group as $packageName => $package)
                <div class="box">
                    <div class="title">{{$packageName}}</div>
                    <ol start="{{$i}}">
                        @foreach ($package as $exam)
                            <li>
                                {{$exam['exam']['name']}}<br>
                                @if ($exam['exam']['comment'])
                                    <small>Obs.: {{$exam['exam']['comment']}}</small>
                                @endif
                            </li>
                            @php($i++)
                        @endforeach
                    </ol>
                    @if ($package[0]['package']['observations'])
                        <small>Obs.: {{$package[0]['package']['observations']}}</small>
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach
</body>
</html>
