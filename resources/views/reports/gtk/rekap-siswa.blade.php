<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 10mm 16mm;
        }

        body {
            color: #0f172a;
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
        }

        .report-title {
            color: #0f172a;
            font-size: 18px;
            font-weight: bold;
            margin: 3px 0;
        }

        .muted {
            color: #64748b;
        }

        .summary {
            background-color: #eff6ff;
            margin: 10px 0;
            padding: 8px;
        }

        .section-title {
            color: #1e3a5f;
            font-size: 11px;
            font-weight: bold;
            margin: 14px 0 6px;
        }

        .records {
            border-collapse: collapse;
            width: 100%;
        }

        .records thead {
            display: table-header-group;
        }

        .records th {
            background-color: #1e3a5f;
            border: 1px solid #1e3a5f;
            color: #fff;
            padding: 7px 5px;
            text-align: left;
        }

        .records td {
            border-bottom: 1px solid #e2e8f0;
            padding: 6px 5px;
            vertical-align: top;
        }

        .records .row-alt td {
            background-color: #f8fafc;
        }

        .center {
            text-align: center;
        }

        .empty {
            color: #64748b;
            padding: 14px !important;
            text-align: center;
        }
    </style>
</head>
<body>
    <table width="100%">
        <tr>
            <td>
                <div class="muted">LAPORAN GELAR TUTUR KARYA</div>
                <div class="report-title">{{ $judul }}</div>
                <div>{{ $kelas }} &mdash; {{ $jenjang }} / {{ $tahunAjar }}</div>
                @if ($pencarian)
                    <div class="muted">Pencarian: {{ $pencarian }}</div>
                @endif
            </td>
            <td class="muted" align="right" valign="top">
                DICETAK<br>
                <strong>{{ $dicetakPada }}</strong>
            </td>
        </tr>
    </table>

    <table class="summary" width="100%">
        <tr>
            <td>
                <strong>Total siswa:</strong> {{ $summary['total'] }}
                &nbsp;&nbsp; <strong>Sudah memilih:</strong> {{ $summary['selected'] }}
                &nbsp;&nbsp; <strong>Belum memilih:</strong> {{ $summary['unselected'] }}
            </td>
        </tr>
    </table>

    <div class="section-title">SISWA SUDAH MEMILIH ({{ $summary['selected'] }})</div>
    <table class="records">
        <thead>
            <tr>
                <th class="center" width="5%">No.</th>
                <th width="41%">Nama Siswa</th>
                <th width="22%">NISN</th>
                <th width="20%">Kelas</th>
                <th width="12%">Jenjang</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($selected as $row)
                <tr class="{{ $loop->even ? 'row-alt' : '' }}">
                    <td class="center muted">{{ $loop->iteration }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td>{{ $row['nomor_induk'] }}</td>
                    <td>{{ $row['kelas_nama'] }}</td>
                    <td>{{ $row['jenjang_nama'] }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="5">Belum ada siswa yang memilih pada kriteria ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">SISWA BELUM MEMILIH ({{ $summary['unselected'] }})</div>
    <table class="records">
        <thead>
            <tr>
                <th class="center" width="5%">No.</th>
                <th width="41%">Nama Siswa</th>
                <th width="22%">NISN</th>
                <th width="20%">Kelas</th>
                <th width="12%">Jenjang</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($unselected as $row)
                <tr class="{{ $loop->even ? 'row-alt' : '' }}">
                    <td class="center muted">{{ $loop->iteration }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td>{{ $row['nomor_induk'] }}</td>
                    <td>{{ $row['kelas_nama'] }}</td>
                    <td>{{ $row['jenjang_nama'] }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="5">Semua siswa sudah memilih pada kriteria ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
