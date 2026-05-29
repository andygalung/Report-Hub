{{-- Header 3 tingkat --}}
<thead>
    <tr>
        <th class="bg-cyan" rowspan="3" style="width:42px">DISTRIK</th>
        <th class="bg-cyan" rowspan="3" style="width:95px">P K S</th>
        <th class="bg-green" colspan="6">T B S ( Ton )</th>
        <th class="bg-blue" colspan="4">Rendemen Kebun Sendiri (%)</th>
        <th class="bg-grey" rowspan="3" style="width:28px">ALB Stock (%)</th>
        <th class="bg-grey" rowspan="3" style="width:32px">Jam Olah</th>
        <th class="bg-pink" rowspan="3" style="width:32px">Utilitas (%)</th>
        <th class="bg-pink" rowspan="3" style="width:38px">Utilitas s/d Hari ini</th>
        <th class="bg-white" rowspan="3">Keterangan</th>
    </tr>
    <tr>
        <th class="bg-green" rowspan="2">Sisa Awal</th>
        <th class="bg-green" colspan="3">Hari ini</th>
        <th class="bg-green" rowspan="2">Diolah Hari ini<br>(KS + Pihak 3)</th>
        <th class="bg-green" rowspan="2">Sisa Akhir</th>
        <th class="bg-blue" colspan="2">RKAP</th>
        <th class="bg-blue" colspan="2">REALISASI</th>
    </tr>
    <tr>
        <th class="bg-green">Kebun Sendiri</th>
        <th class="bg-green">Pihak III</th>
        <th class="bg-green">Jumlah</th>
        <th class="bg-blue">MS</th>
        <th class="bg-blue">IS</th>
        <th class="bg-blue">MS</th>
        <th class="bg-blue">IS</th>
    </tr>
</thead>
<tbody>
@foreach($data['distribusi'] as $row)
    @php
        $vals = $row['values'];
        $style = $row['row_style'] ?? null;
        $rowClass = match($style) {
            'district' => 'row-total-district',
            'yellow' => 'row-total-yellow',
            'orange' => 'row-total-orange',
            'green' => 'row-total-green',
            default => '',
        };
    @endphp
    <tr class="{{ $rowClass }}">
        @if(($row['distrik_rowspan'] ?? 0) > 0)
            <td class="bg-cyan text-bold" rowspan="{{ $row['distrik_rowspan'] }}">{{ $row['distrik'] }}</td>
        @elseif(($row['is_total'] ?? false) && $style !== 'district')
            <td class="bg-cyan"></td>
        @endif

        <td class="bg-cyan text-left {{ ($row['is_total'] ?? false) ? 'text-bold' : '' }}">{{ $row['pks'] }}</td>

        <td class="bg-green">{{ $vals['Sisa Awal'] ?? '-' }}</td>
        <td class="bg-green">{{ $vals['Kebun Sendiri'] ?? '-' }}</td>
        <td class="bg-green">{{ $vals['Pihak III'] ?? '-' }}</td>
        <td class="bg-green">{{ $vals['Jumlah'] ?? '-' }}</td>
        <td class="bg-green text-red">{{ $vals['Diolah Hari Ini'] ?? '-' }}</td>
        <td class="bg-green">{{ $vals['Sisa Akhir'] ?? '-' }}</td>
        <td class="bg-blue text-blue">{{ $vals['RKAP MS'] ?? '-' }}</td>
        <td class="bg-blue text-blue">{{ $vals['RKAP IS'] ?? '-' }}</td>
        <td class="bg-blue">{{ $vals['Real MS'] ?? '-' }}</td>
        <td class="bg-blue">{{ $vals['Real IS'] ?? '-' }}</td>
        <td class="bg-grey">{{ $vals['ALB Stock'] ?? '-' }}</td>
        <td class="bg-grey">{{ $vals['Jam Olah'] ?? '-' }}</td>
        <td class="bg-pink">{{ $vals['Utilitas'] ?? '-' }}</td>
        <td class="bg-pink">{{ $vals['Utilitas s/d Hari ini'] ?? '-' }}</td>
        <td class="bg-white text-left keterangan">{{ $vals['Keterangan'] ?? '-' }}</td>
    </tr>
@endforeach
</tbody>
