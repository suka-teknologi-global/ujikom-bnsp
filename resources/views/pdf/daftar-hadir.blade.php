<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Daftar Hadir Uji Kompetensi</title>
    <style>
        @page {
            margin: 140px 0 120px 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 16px;
            color: #111;
            margin: 140px 0 120px 0;
            padding: 0;
            line-height: 1.45;
        }

        .header {
            position: fixed;
            top: -140px;
            left: 0;
            right: 0;
            width: 100%;
        }

        .header img {
            width: 100%;
            height: auto;
            display: block;
        }

        .footer {
            position: fixed;
            bottom: -120px;
            left: 0;
            right: 0;
            width: 100%;
        }

        .footer img {
            width: 100%;
            height: auto;
            display: block;
        }

        .content {
            padding: 0 3cm;
        }

        h1 {
            text-align: center;
            font-size: 22px;
            margin: 2px 0;
            letter-spacing: 0.4px;
            text-decoration: underline;
        }

        .meta-table {
            width: 100%;
            margin: 14px 0 18px;
            border-collapse: collapse;
            font-size: 16px;
        }

        .meta-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .meta-table .label {
            width: 22%;
        }

        table.attendance {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0 18px;
            font-size: 16px;
        }

        table.attendance th,
        table.attendance td {
            border: 1px solid #444;
            padding: 6px 8px;
            vertical-align: top;
        }

        table.attendance th {
            text-align: center;
            background: #efefef;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .signature-section {
            margin-top: 24px;
        }

        .signature-label {
            margin: 0 0 6px;
        }

        .signature-title {
            margin: 0 0 10px;
            font-weight: bold;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }

        .signature-box {
            width: 33.33%;
            text-align: center;
            padding: 8px 6px 0;
            height: 120px;
            vertical-align: bottom;
        }

        .signature-line {
            border-bottom: 1px solid #111;
            margin: 46px 24px 8px;
        }

        .signature-name {
            font-weight: bold;
            font-size: 15px;
        }
    </style>
</head>

<div class="header">
    @if ($headerBa)
    <img src="{{ $headerBa }}" alt="Header Berita Acara">
    @endif
</div>

<body>
    <div class="content">
        <h1>DAFTAR HADIR</h1>
        <h1>UJI KOMPETENSI</h1>

        <table class="meta-table">
            <tbody>
                <tr>
                    <td class="label">Kode Uji</td>
                    <td>: {{ $record->kode_uji ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Program</td>
                    <td>: {{ $record->program?->nama_program ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Skema</td>
                    <td>: {{ $record->skema ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Instansi</td>
                    <td>: {{ $record->instansi?->nama_instansi ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Tanggal Uji</td>
                    <td>: {{ $tanggalUji->translatedFormat('l, d F Y') }}</td>
                </tr>
            </tbody>
        </table>

        <table class="attendance">
            <thead>
                <tr>
                    <th style="width: 8%;">No</th>
                    <th>Nama Lengkap</th>
                    <th style="width: 30%;">Tanda Tangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($record->siswas as $index => $siswa)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $siswa->user?->name ?? '-' }}</td>
                    <td></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="signature-section">
            <p class="signature-label">Mengetahui,</p>
            <p class="signature-title">Asesor (Tanda Tangan Basah)</p>

            <table class="signature-table">
                @php($asesorChunks = $record->asesors->chunk(3))
                @if ($asesorChunks->isEmpty())
                <tr>
                    <td class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-name">-</div>
                    </td>
                </tr>
                @else
                @foreach ($asesorChunks as $chunk)
                <tr>
                    @foreach ($chunk as $asesor)
                    <td class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-name">{{ $asesor->user?->name ?? '-' }}</div>
                    </td>
                    @endforeach
                    @for ($i = $chunk->count(); $i < 3; $i++)
                        <td class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-name">&nbsp;</div>
                        </td>
                        @endfor
                </tr>
                @endforeach
                @endif
            </table>
        </div>
    </div>
</body>

<div class="footer">
    @if ($footerBa)
    <img src="{{ $footerBa }}" alt="Footer Berita Acara">
    @endif
</div>

</html>