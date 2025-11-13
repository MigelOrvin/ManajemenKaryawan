<table>
    <thead>
        <tr>
            <th colspan="{{ count($dates) + 4 }}" style="text-align:center;font-size:16pt;font-weight:bold;background-color:#3b82f6;color:#ffffff;">
                LAPORAN ABSENSI KARYAWAN
            </th>
        </tr>
        <tr>
            <th colspan="{{ count($dates) + 4 }}" style="text-align:center;font-size:11pt;background-color:#eff6ff;color:#1e3a8a;">
                Periode: {{ $period }}
            </th>
        </tr>
        @if($divisi || $search)
        <tr>
            <th colspan="{{ count($dates) + 4 }}" style="text-align:center;font-size:9pt;background-color:#f8fafc;color:#475569;">
                @if($divisi) Divisi: {{ $divisi }} @endif
                @if($search) | Pencarian: "{{ $search }}" @endif
            </th>
        </tr>
        @endif
        <tr>
            <th style="background-color:#2563eb;color:#ffffff;font-weight:bold;text-align:center;">Nama</th>
            <th style="background-color:#2563eb;color:#ffffff;font-weight:bold;text-align:center;">Departemen</th>
            @foreach($dates as $date)
                @php
                    $dayNum = (int)date('j', strtotime($date));
                    $dow = (int)date('w', strtotime($date));
                    $isSunday = $dow === 0;
                    $bgColor = $isSunday ? '#fee2e2' : '#2563eb';
                    $textColor = $isSunday ? '#991b1b' : '#ffffff';
                @endphp
                <th style="background-color:{{ $bgColor }};color:{{ $textColor }};font-weight:bold;text-align:center;">{{ $dayNum }}</th>
            @endforeach
            <th style="background-color:#22c55e;color:#ffffff;font-weight:bold;text-align:center;">Hadir</th>
            <th style="background-color:#ef4444;color:#ffffff;font-weight:bold;text-align:center;">Tidak Hadir</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $employee)
        <tr>
            <td style="text-align:left;font-weight:bold;">{{ $employee['nama'] }}</td>
            <td style="text-align:center;">{{ $employee['departemen'] }}</td>
            
            @foreach($dates as $date)
                @php
                    $attendance = $employee['dates'][$date];
                    $isSunday = $attendance['dow'] === 0;
                    $hasIn = $attendance['jam_masuk'] !== '-';
                    $hasOut = $attendance['jam_keluar'] !== '-';
                    
                    // Format time
                    $timeIn = $hasIn ? substr($attendance['jam_masuk'], 0, 5) : '-';
                    $timeOut = $hasOut ? substr($attendance['jam_keluar'], 0, 5) : '-';
                    
                    $cellValue = ($hasIn || $hasOut) ? $timeIn . "\n" . $timeOut : '-';
                    $bgColor = $isSunday ? '#fee2e2' : (($hasIn || $hasOut) ? '#ffffff' : '#f8fafc');
                @endphp
                
                <td style="background-color:{{ $bgColor }};text-align:center;vertical-align:middle;white-space:pre-wrap;">{{ $cellValue }}</td>
            @endforeach
            
            <td style="background-color:#dcfce7;color:#166534;font-weight:bold;text-align:center;">{{ $employee['hadir'] }}</td>
            <td style="background-color:#fee2e2;color:#991b1b;font-weight:bold;text-align:center;">{{ $employee['tidak_hadir'] }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="{{ count($dates) + 4 }}" style="text-align:right;font-size:8pt;color:#94a3b8;background-color:#f8fafc;">
                Dicetak pada: {{ date('d M Y H:i') }} | Total Karyawan: {{ count($data) }}
            </td>
        </tr>
    </tfoot>
</table>
