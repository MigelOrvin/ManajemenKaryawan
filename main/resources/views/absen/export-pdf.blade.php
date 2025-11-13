<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @page {
            size: A4 landscape;
            margin: 8mm 6mm;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 8pt;
            color: #000000;
            line-height: 1.3;
        }

        .header {
            text-align: center;
            margin-bottom: 8px;
            padding: 8px;
            border: 2.5px solid #0066cc;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        }

        .header h1 {
            font-size: 15pt;
            font-weight: 700;
            color: #000000;
            margin-bottom: 3px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .header .period {
            font-size: 10pt;
            color: #000000;
            font-weight: 600;
            margin-top: 2px;
            padding: 3px 8px;
            background: #ffffff;
            border: 1px solid #0066cc;
            display: inline-block;
        }

        .header .meta {
            font-size: 7.5pt;
            color: #333333;
            margin-top: 2px;
            font-weight: 500;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        th {
            background: linear-gradient(135deg, #90caf9 0%, #64b5f6 100%);
            color: #000000;
            font-weight: 700;
            padding: 3px 1px;
            text-align: center;
            border: 1px solid #0d47a1;
            vertical-align: middle;
        }

        th.nama-col {
            width: 95px;
            font-size: 8pt;
        }

        th.date-col {
            width: 18px;
            font-size: 8pt;
            padding: 4px 0;
            height: 50px;
            font-weight: 700;
        }

        th.summary-col {
            width: 20px;
            font-size: 7.5pt;
        }

        td {
            border: 0.8px solid #666666;
            padding: 2px 1px;
            text-align: center;
            vertical-align: middle;
        }

        td.nama-cell {
            text-align: left;
            font-weight: 700;
            color: #000000;
            padding-left: 3px;
            font-size: 7.5pt;
            max-width: 95px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dept-header {
            background: linear-gradient(135deg, #ffcc80 0%, #ffb74d 100%);
            color: #000000;
            font-weight: 700;
            font-size: 9pt;
            padding: 5px 8px;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 2px solid #f57c00;
            margin-top: 6px;
        }

        .time-cell {
            line-height: 1.15;
            font-size: 5.8pt;
            padding: 1px 0;
            font-weight: 600;
        }

        .time-in {
            color: #1565c0;
            font-weight: 700;
        }

        .time-out {
            color: #d84315;
            font-weight: 700;
        }

        /* Print-optimized: Strong visual separation */
        .sunday-cell {
            background-color: #ffccbc !important;
            font-weight: 700;
            font-style: italic;
            color: #bf360c;
        }

        .empty-cell {
            background-color: inherit;
            color: #999999;
            font-weight: 400;
        }

        .has-attendance {
            background-color: inherit;
            font-weight: 600;
        }

        .summary-cell {
            font-weight: 700;
            font-size: 8.5pt;
            color: #000000;
            border-left: 2px solid #000000;
        }

        .hadir-cell {
            background-color: #c8e6c9;
            border: 1.8px solid #2e7d32;
            color: #1b5e20;
            font-weight: 700;
        }

        .tidak-hadir-cell {
            background-color: #ffcdd2;
            border: 1.8px solid #c62828;
            color: #b71c1c;
            font-weight: 700;
        }

        th.summary-col {
            width: 22px;
            font-size: 8pt;
            border-left: 2px solid #000000;
        }

        tbody tr:nth-child(odd) {
            background-color: #f8f9fa;
        }

        tbody tr:nth-child(even) {
            background-color: #e3f2fd;
        }

        tbody tr {
            border-top: 1.2px solid #b0bec5;
        }

        tbody tr:hover {
            background-color: #bbdefb;
        }

        .footer {
            margin-top: 6px;
            padding-top: 4px;
            border-top: 1.5px solid #000000;
            font-size: 6.5pt;
            color: #333333;
            font-weight: 500;
        }

        .footer-left {
            float: left;
        }

        .footer-right {
            float: right;
        }

        .footer-center {
            text-align: center;
            font-weight: 600;
        }

        .legend {
            margin-top: 5px;
            font-size: 6.5pt;
            color: #000000;
            text-align: left;
            padding: 5px 8px;
            background: #ffffff;
            border: 1.5px solid #000000;
            font-weight: 600;
        }

        .legend-item {
            display: inline-block;
            margin-right: 12px;
        }

        .legend-box {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid #000;
            vertical-align: middle;
            margin-right: 3px;
        }

        .summary-info {
            margin-top: 6px;
            padding: 6px 8px;
            background: #e8e8e8;
            border: 1.5px solid #000000;
            font-size: 7pt;
            font-weight: 600;
        }

        .summary-info-item {
            display: inline-block;
            margin-right: 20px;
        }

        /* Adaptive sizing for many dates */
        @php
            $dateCount = count($dates);
        @endphp
        
        @if($dateCount > 28)
        th.date-col {
            width: 16px;
            font-size: 6.5pt;
        }
        .time-cell {
            font-size: 5.2pt;
            padding: 0.5px 0;
        }
        td.nama-cell {
            width: 85px;
            font-size: 7pt;
        }
        th.nama-col {
            width: 85px;
            font-size: 7.5pt;
        }
        @endif

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ABSENSI</h1>
        <div class="period">{{ $period }}@if($divisi) - {{ $divisi }}@endif</div>
    </div>

    @php
        $groupedData = [];
        foreach($data as $employee) {
            $dept = $employee['departemen'];
            if (!isset($groupedData[$dept])) {
                $groupedData[$dept] = [];
            }
            $groupedData[$dept][] = $employee;
        }
    @endphp

    @foreach($groupedData as $departemen => $employees)
        <div class="dept-header">{{ strtoupper($departemen) }}</div>
        
        <table>
            <thead>
                <tr>
                    <th class="nama-col">NAMA</th>
                    @foreach($dates as $date)
                        @php
                            $dayNum = (int)date('j', strtotime($date));
                            $dow = (int)date('w', strtotime($date));
                            $isSunday = $dow === 0;
                        @endphp
                        <th class="date-col {{ $isSunday ? 'sunday-cell' : '' }}">{{ $dayNum }}</th>
                    @endforeach
                    <th class="summary-col">Hadir</th>
                    <th class="summary-col">Tidak Hadir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr>
                    <td class="nama-cell">{{ $employee['nama'] }}</td>
                    
                    @foreach($dates as $date)
                        @php
                            $attendance = $employee['dates'][$date];
                            $isSunday = $attendance['dow'] === 0;
                            $hasIn = $attendance['jam_masuk'] !== '-';
                            $hasOut = $attendance['jam_keluar'] !== '-';
                            
                            $timeIn = $hasIn ? substr($attendance['jam_masuk'], 0, 5) : '-';
                            $timeOut = $hasOut ? substr($attendance['jam_keluar'], 0, 5) : '-';
                        @endphp
                        
                        <td class="time-cell {{ $isSunday ? 'sunday-cell' : '' }} {{ (!$hasIn && !$hasOut) ? 'empty-cell' : 'has-attendance' }}">
                            @if($hasIn || $hasOut)
                                <span class="time-in">{{ $timeIn }}</span><br>
                                <span class="time-out">{{ $timeOut }}</span>
                            @else
                                -
                            @endif
                        </td>
                    @endforeach
                    
                    <td class="summary-cell hadir-cell">{{ $employee['hadir'] }}</td>
                    <td class="summary-cell tidak-hadir-cell">{{ $employee['tidak_hadir'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <div class="summary-info">
        <span class="summary-info-item"><strong>Total Pegawai:</strong> {{ count($data) }}</span>
        @if($divisi)
        <span class="summary-info-item"><strong>Divisi:</strong> {{ $divisi }}</span>
        @endif
        <span class="summary-info-item" style="float:right;"><strong>Dicetak:</strong> {{ date('d/m/Y H:i') }}</span>
    </div>

    <div class="legend">
        <strong>KETERANGAN:</strong>
        <span class="legend-item"><span class="legend-box" style="background:#ffccbc;"></span> Hari Minggu/Libur</span>
        <span class="legend-item"><span class="legend-box" style="background:#e3f2fd;"></span> Baris Genap</span>
        <span class="legend-item"><span class="legend-box" style="background:#f8f9fa;"></span> Baris Ganjil</span>
        <span class="legend-item">│</span>
        <span class="legend-item"><strong>Format Waktu:</strong> <span style="color:#1565c0;">Atas = Jam Masuk</span>, <span style="color:#d84315;">Bawah = Jam Keluar</span></span>
    </div>
</body>
</html>
