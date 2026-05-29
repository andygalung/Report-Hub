@extends('layouts.app')

@section('title', 'Laporan Harian PKS')
@section('page-title', 'Laporan Harian PKS')
@section('breadcrumb', 'Laporan › Harian PKS')

@section('topbar-actions')
    <form method="POST" action="{{ route('laporan.harian.sync') }}" style="margin:0">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
        <button type="submit" class="btn btn-outline btn-sm" title="Sync dari Google Sheets">
            <i class="fas fa-sync-alt"></i> Sync
        </button>
    </form>
    @if(!empty($data['distribusi']))
        <a href="{{ route('laporan.harian.pdf', ['tanggal' => $tanggal]) }}" class="btn btn-danger btn-sm">
            <i class="fas fa-file-pdf"></i> PDF
        </a>
        <a href="{{ route('laporan.harian.excel', ['tanggal' => $tanggal]) }}" class="btn btn-accent btn-sm">
            <i class="fas fa-file-excel"></i> Excel
        </a>
    @endif
@endsection

@push('styles')
<style>
    .filter-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .filter-label { font-size: 13px; font-weight: 600; color: var(--text-secondary); white-space: nowrap; }

    .sync-info { font-size: 11px; color: var(--text-muted); margin-left: auto; display: flex; align-items: center; gap: 6px; }
    .sync-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--success); }

    /* Laporan table styling */
    .laporan-wrap {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid var(--border);
    }

    .laporan-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        min-width: 1200px;
        background: var(--bg-card);
    }

    .laporan-table thead tr.header-title th {
        background: #1a3a2a;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        padding: 12px;
        letter-spacing: 0.5px;
    }

    .laporan-table thead tr.header-date th {
        background: #162d20;
        color: #a8d5b8;
        font-size: 12px;
        text-align: center;
        padding: 8px;
    }

    .laporan-table thead tr.header-group th {
        background: #1e3828;
        color: #c8e6c9;
        font-size: 10px;
        font-weight: 700;
        text-align: center;
        padding: 7px 8px;
        border: 1px solid #2d5a3a;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .laporan-table thead tr.header-sub th {
        background: #152515;
        color: #81c784;
        font-size: 10px;
        font-weight: 600;
        text-align: center;
        padding: 6px 8px;
        border: 1px solid #2d5a3a;
    }

    .laporan-table tbody td {
        padding: 7px 10px;
        border: 1px solid #21302a;
        color: var(--text-primary);
        font-size: 11px;
        text-align: center;
        vertical-align: middle;
    }

    .laporan-table thead th { font-size: 9px; padding: 5px 4px; }
    .laporan-table .bg-cyan { background: #d0e0e3; color: #111; }
    .laporan-table .bg-green { background: #d9ead3; color: #111; }
    .laporan-table .bg-blue { background: #cfe2f3; color: #111; }
    .laporan-table .bg-grey { background: #eeeeee; color: #111; }
    .laporan-table .bg-pink { background: #ead1dc; color: #111; }
    .laporan-table .bg-white { background: #fff; color: #111; }
    .laporan-table .text-red { color: #cc0000; font-weight: 700; }
    .laporan-table .text-blue { color: #1155cc; }
    .laporan-table .text-left { text-align: left; }
    .laporan-table .text-bold { font-weight: 700; }
    .laporan-table .row-total-district td { background: #93c47d !important; font-weight: 700; }
    .laporan-table .row-total-yellow td { background: #ffff00 !important; font-weight: 700; color: #111; }
    .laporan-table .row-total-orange td { background: #f6b26b !important; font-weight: 700; color: #111; }
    .laporan-table .row-total-green td { background: #b6d7a8 !important; font-weight: 700; color: #111; }
    .laporan-table .keterangan { text-align: left; font-size: 10px; max-width: 180px; }
    .pabrik-table { margin-top: 16px; min-width: 900px; }
    .pabrik-table th, .pabrik-table td { border: 1px solid #21302a; padding: 6px 8px; font-size: 11px; text-align: center; }

    /* Produksi section */
    .produksi-section {
        margin-top: 24px;
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid var(--border);
    }

    .produksi-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        min-width: 900px;
        background: var(--bg-card);
    }

    .produksi-table thead th {
        background: #1a3a4a;
        color: #93c5fd;
        font-size: 10px;
        font-weight: 700;
        text-align: center;
        padding: 8px 10px;
        border: 1px solid #2d4a5a;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .produksi-table thead tr:first-child th {
        background: #12253a;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
    }

    .produksi-table tbody td {
        padding: 6px 10px;
        border: 1px solid #1e2d38;
        color: var(--text-primary);
        text-align: center;
    }

    .produksi-table .col-uraian { text-align: left; color: var(--text-secondary); }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
    }
    .empty-state i { font-size: 48px; margin-bottom: 16px; opacity: 0.3; }
    .empty-state h3 { font-size: 18px; color: var(--text-secondary); margin-bottom: 8px; }
    .empty-state p { font-size: 13px; }
</style>
@endpush

@section('content')

{{-- Filter Tanggal --}}
<div class="filter-card">
    <div class="filter-label"><i class="fas fa-calendar-alt" style="color:var(--primary-light)"></i> Pilih Tanggal:</div>
    <form method="GET" action="{{ route('laporan.harian') }}" class="flex items-center gap-2">
        <input type="date" name="tanggal" value="{{ $tanggal }}"
               class="form-control" style="width:180px; margin-bottom:0"
               max="{{ date('Y-m-d') }}"
               onchange="this.form.submit()">
    </form>

    @if(!empty($availableDates))
    <select class="form-control" style="width:200px; margin-bottom:0"
            onchange="window.location='{{ route('laporan.harian') }}?tanggal='+this.value">
        <option value="">— Pilih dari sheet —</option>
        @foreach($availableDates as $d)
            <option value="{{ $d }}" {{ $d === $tanggal ? 'selected' : '' }}>
                {{ \Carbon\Carbon::parse($d)->locale('id')->isoFormat('D MMMM YYYY') }}
            </option>
        @endforeach
    </select>
    @endif

    <div class="sync-info">
        @if(!empty($data['synced_at']))
            <span class="sync-dot"></span>
            Sync terakhir: {{ $data['synced_at']->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}
        @else
            <span style="width:7px;height:7px;border-radius:50%;background:var(--warning);display:inline-block"></span>
            Belum disinkronisasi
        @endif
    </div>
</div>

{{-- Error message --}}
@if(!empty($data['error']))
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i>
    <strong>Gagal mengambil data:</strong> {{ $data['error'] }}
    <form method="POST" action="{{ route('laporan.harian.sync') }}" style="margin:0; margin-left:auto">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-redo"></i> Coba Lagi</button>
    </form>
</div>
@endif

{{-- ═══════════════════════════════════════════════ --}}
{{-- TABEL DISTRIBUSI (Data dari sheet 02.DISTRIBUSI) --}}
{{-- ═══════════════════════════════════════════════ --}}

<div class="card mb-6">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-table" style="color:var(--primary-light); margin-right:8px"></i>Laporan Harian PKS</span>
        <span style="font-size:13px; color:var(--accent); font-weight:600">
            {{ $data['tanggal_label'] }}
        </span>
    </div>

    @if(empty($data['distribusi']))
        <div class="empty-state">
            <i class="fas fa-database"></i>
            <h3>Data Tidak Ditemukan</h3>
            <p>Tidak ada data untuk tanggal <strong>{{ $data['tanggal_label'] }}</strong>.<br>
               Coba klik <strong>Sync</strong> untuk mengambil data terbaru dari Google Sheets.</p>
        </div>
    @else
        <div class="laporan-wrap">
            <div style="text-align:center;padding:10px;background:#b6d7a8;color:#111;font-weight:700;font-size:15px;border:1px solid #333">
                Laporan Harian PKS
            </div>
            <div style="text-align:center;padding:6px;font-weight:700;border:1px solid #333;border-top:0">
                {{ $data['tanggal_label'] }}
            </div>
            <table class="laporan-table" style="border:1px solid #333">
                @include('laporan.harian._table')
            </table>

            @if(!empty($data['pabrik']))
            <table class="laporan-table pabrik-table" style="border:1px solid #333">
                <thead>
                    <tr>
                        <th class="bg-cyan" rowspan="2">Pabrik</th>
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
                                @if(!empty($pabrik['subtitle']))<br><small>{{ $pabrik['subtitle'] }}</small>@endif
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
                            <td class="bg-white keterangan">{{ $pv['Keterangan'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    @endif
</div>


@endsection
