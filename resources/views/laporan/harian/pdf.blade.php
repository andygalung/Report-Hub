<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Harian PKS — {{ $data['tanggal_label'] }}</title>
    <style>
        @page { margin: 0.4cm; }
        * { box-sizing: border-box; }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 6.5pt;
            color: #000;
            margin: 0;
            padding: 0;
            line-height: 1.15;
        }
        .header-container { text-align: center; margin-bottom: 4px; }
        .header-container h1 {
            font-size: 13pt;
            margin: 0;
            font-weight: bold;
            background: #b6d7a8;
            padding: 4px 8px;
            border: 1px solid #000;
        }
        .header-container h2 {
            font-size: 10pt;
            margin: 2px 0 4px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        th, td {
            border: 1px solid #000;
            padding: 1px 2px;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
            font-size: 6pt;
        }
        .bg-cyan { background-color: #d0e0e3 !important; }
        .bg-green { background-color: #d9ead3 !important; }
        .bg-blue { background-color: #cfe2f3 !important; }
        .bg-grey { background-color: #eeeeee !important; }
        .bg-pink { background-color: #ead1dc !important; }
        .bg-white { background-color: #ffffff !important; }
        thead th { background-color: #a4c2f4; font-weight: bold; font-size: 5.8pt; }
        .row-total-district td { background-color: #93c47d !important; font-weight: bold; }
        .row-total-yellow td { background-color: #ffff00 !important; font-weight: bold; }
        .row-total-orange td { background-color: #f6b26b !important; font-weight: bold; }
        .row-total-green td { background-color: #b6d7a8 !important; font-weight: bold; }
        .text-left { text-align: left; padding-left: 3px; }
        .text-bold { font-weight: bold; }
        .text-red { color: #cc0000 !important; font-weight: bold; }
        .text-blue { color: #1155cc !important; }
        .keterangan { font-size: 5.5pt; }
        .pabrik-wrap { margin-top: 8px; }
        .pabrik-title { font-size: 7pt; font-weight: bold; margin-bottom: 2px; }
        .footer {
            margin-top: 6px;
            font-size: 5.5pt;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header-container">
        <h1>Laporan Harian PKS</h1>
        <h2>{{ $data['tanggal_label'] }}</h2>
    </div>

    <table>
        @include('laporan.harian._table')
    </table>

    @if(!empty($data['pabrik']))
    <div class="pabrik-wrap">
        <table>
            <thead>
                <tr>
                    <th class="bg-cyan" rowspan="2" style="width:80px">Pabrik</th>
                    <th class="bg-green" colspan="5">Inti (Ton)</th>
                    <th class="bg-blue" colspan="2">Rendemen (%)</th>
                    <th class="bg-grey" rowspan="2">ALB Stock (%)</th>
                    <th class="bg-grey" rowspan="2">Jam Olah</th>
                    <th class="bg-pink" rowspan="2">Utilitas</th>
                    <th class="bg-white" rowspan="2">Keterangan</th>
                </tr>
                <tr>
                    <th class="bg-green">Sisa Inti Awal</th>
                    <th class="bg-green">Diterima</th>
                    <th class="bg-green">Jumlah</th>
                    <th class="bg-green">Diolah</th>
                    <th class="bg-green">Sisa Akhir</th>
                    <th class="bg-blue">PKO</th>
                    <th class="bg-blue">PKM</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['pabrik'] as $pabrik)
                    @php $pv = $pabrik['values']; @endphp
                    <tr>
                        <td class="bg-cyan text-left text-bold">
                            {{ $pabrik['pabrik'] }}
                            @if(!empty($pabrik['subtitle']))
                                <br><span style="font-weight:normal;font-size:5.5pt">{{ $pabrik['subtitle'] }}</span>
                            @endif
                        </td>
                        <td class="bg-green">{{ $pv['Sisa Inti Awal'] ?? '-' }}</td>
                        <td class="bg-green">{{ $pv['Diterima'] ?? '-' }}</td>
                        <td class="bg-green">{{ $pv['Jumlah'] ?? '-' }}</td>
                        <td class="bg-green text-red">{{ $pv['Diolah'] ?? '-' }}</td>
                        <td class="bg-green">{{ $pv['Sisa Akhir'] ?? '-' }}</td>
                        <td class="bg-blue">{{ $pv['PKO'] ?? '-' }}</td>
                        <td class="bg-blue">{{ $pv['PKM'] ?? '-' }}</td>
                        <td class="bg-grey">{{ $pv['ALB Stock'] ?? '-' }}</td>
                        <td class="bg-grey">{{ $pv['Jam Olah'] ?? '-' }}</td>
                        <td class="bg-pink">{{ $pv['Utilitas'] ?? '-' }}</td>
                        <td class="bg-white text-left keterangan">{{ $pv['Keterangan'] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        Dicetak: {{ now()->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }} WIB | ReportHub
    </div>
</body>
</html>
