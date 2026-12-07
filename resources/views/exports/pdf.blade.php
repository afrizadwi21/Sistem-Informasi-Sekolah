<!DOCTYPE html>
<html>
<head>
    <title>Export PDF - {{ $title }}</title>
    <style>
        @page { margin: 1cm; }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 11px; 
            color: #334155;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 2px solid #4f46e5;
        }
        .header h1 { 
            margin: 0; 
            color: #1e293b; 
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header p {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 12px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px;
            table-layout: auto;
        }
        th { 
            background-color: #4f46e5; 
            color: white; 
            font-weight: bold; 
            padding: 12px 8px;
            text-align: left;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 1px;
            border: 1px solid #4338ca;
        }
        td { 
            border: 1px solid #e2e8f0; 
            padding: 10px 8px; 
            text-align: left; 
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .footer { 
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: right; 
            font-size: 9px; 
            color: #94a3b8;
            padding: 10px 0;
            border-top: 1px solid #e2e8f0;
        }
        .summary {
            margin-top: 20px;
            font-weight: bold;
            color: #475569;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Sistem PPLG</p>
    </div>
    
    <table>
        <thead>
            <tr>
                @foreach($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        Total Data: {{ count($data) }} records
    </div>

    <div class="footer">
        Dicetak oleh: {{ Auth::user()->username }} | Tanggal: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i:s') }}
    </div>
</body>
</html>
