<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Laporan Uji Kompetensi</title>
    <style>
        @page {
            margin: 24px 36px 32px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 14px;
            color: #111;
            margin: 0;
            padding: 0;
            line-height: 1.45;
        }

        .header {
            display: table;
            width: 100%;
            margin-bottom: 12px;
        }

        .header .logo,
        .header .title {
            display: table-cell;
            vertical-align: middle;
        }

        .header .logo {
            width: 100px;
        }

        .header .logo img {
            width: 88px;
            height: auto;
        }

        .header .title {
            text-align: center;
        }

        .header .title h1 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .header .title p {
            margin: 4px 0 0;
            font-size: 13px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin: 16px 0 8px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px 8px;
            vertical-align: top;
        }

        th {
            text-align: left;
            background: #f0f0f0;
        }

        .table-compact th,
        .table-compact td {
            padding: 5px 6px;
        }

        .text-center {
            text-align: center;
        }

        .muted {
            color: #555;
        }

        .footer {
            margin-top: 18px;
            font-size: 12px;
            text-align: right;
        }

        a {
            color: #0b5aa6;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="logo">
            @if ($logoStg)
            <img src="{{ $logoStg }}" alt="Logo STG">
            @endif
        </div>
        <div class="title">
            <h1>Laporan Uji Kompetensi</h1>
            <p class="muted">PT. Suka Teknologi Global</p>
        </div>
    </div>

    <div class="section-title">Informasi Uji Kompetensi</div>
    <table class="table-compact">
        <tbody>
            <tr>
                <th style="width: 32%;">Program</th>
                <td>{{ $record->program?->nama_program ?? '-' }}</td>
            </tr>
            <tr>
                <th>Skema Uji Kompetensi</th>
                <td>{{ $record->skema ?? '-' }}</td>
            </tr>
            <tr>
                <th>Waktu Uji</th>
                <td>{{ $tanggalUji->translatedFormat('l, d F Y H:i') }} WIB</td>
            </tr>
            <tr>
                <th>Nama Instansi</th>
                <td>{{ $record->instansi?->nama_instansi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Link Berita Acara</th>
                <td>
                    @if ($beritaAcaraLink !== '-')
                    <a href="{{ $beritaAcaraLink }}">{{ $beritaAcaraLink }}</a>
                    @else
                    -
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Ringkasan Peserta</div>
    <table class="table-compact">
        <tbody>
            <tr>
                <th style="width: 32%;">Jumlah Siswa Total</th>
                <td>{{ $jumlahSiswaTotal }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Jumlah Siswa per Asesor</div>
    <table class="table-compact">
        <thead>
            <tr>
                <th style="width: 10%;" class="text-center">No</th>
                <th>Nama Asesor</th>
                <th style="width: 25%;" class="text-center">Jumlah Siswa</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($asesorStats as $index => $asesor)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $asesor['name'] }}</td>
                <td class="text-center">{{ $asesor['total'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">-</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Rekapitulasi Keterangan</div>
    <table class="table-compact">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th style="width: 25%;" class="text-center">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($keteranganCounts as $label => $count)
            <tr>
                <td>{{ $label }}</td>
                <td class="text-center">{{ $count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }} WIB
    </div>
</body>

</html>