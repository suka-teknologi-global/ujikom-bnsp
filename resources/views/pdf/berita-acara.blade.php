<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Berita Acara Uji Kompetensi</title>
    <style>
        @page {
            margin: 140px 0 120px 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 18px;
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
            font-size: 24px;
            margin: 2px 0;
            letter-spacing: 0.4px;
            text-decoration: underline;
        }

        p {
            margin: 0 0 10px;
            text-align: justify;
        }

        .intro {
            margin-top: 24px;
            margin-left: 0;
            margin-right: 0;
            font-size: 18px;
        }

        .stats {
            margin-left: 0;
            margin-right: 0;
        }

        .strong {
            font-weight: bold;
            margin-top: 4px;
        }

        table {
            width: calc(100% - 36px);
            border-collapse: collapse;
            margin: 18px 0;
            font-size: 18px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px 8px;
            vertical-align: top;
        }

        th {
            text-align: center;
            background: #efefef;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .signature {
            margin-top: 24px;
            width: 100%;
            text-align: center;
        }

        .signature .place-date {
            text-align: center;
            margin-bottom: 6px;
        }

        .signature .title {
            text-align: center;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .signature-block {
            width: 260px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            height: 200px;
        }

        .cap {
            position: absolute;
            left: 38px;
            top: 58px;
            width: 130px;
            opacity: 0.95;
        }

        .ttd {
            position: absolute;
            left: 70px;
            top: 38px;
            width: 190px;
            z-index: 2;
        }

        .name {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 6px;
            font-weight: bold;
            text-decoration: underline;
            font-size: 18px;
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
        <h1>BERITA ACARA</h1>
        <h1>UJI KOMPETENSI</h1>

        <p class="intro">
            Pada hari ini, Hari/Tanggal: <strong>{{ $tanggalUji->translatedFormat('l, d F Y') }}</strong>. Waktu/Pukul: 08.00 WIB s.d 15.00 WIB.
            Bertempat di: <strong>{{ $record->instansi?->nama_instansi ?? '-' }}</strong> telah dilaksanakan Uji Kompetensi Keahlian (UKK)
            Mandiri pada program keahlian: <strong>{{ $record->program?->nama_program ?? '-' }}</strong> sebagai berikut:
        </p>

        <p class="stats"><strong>Jumlah peserta yang mengikuti:</strong> {{ $record->siswas->count() }} peserta.</p>
        <p class="stats">Jumlah peserta yang dinyatakan <strong>Kompeten</strong>: {{ $jumlahSiswaKompeten }} peserta.</p>
        <p class="stats">Jumlah peserta yang dinyatakan <strong>Belum Kompeten</strong>: {{ $jumlahSiswaBelumKompeten }} peserta.</p>

        <p class="strong" style="margin:0px 60px">Dengan rincian sebagai berikut:</p>

        <table>
            <thead>
                <tr>
                    <th style="width: 6%;">No</th>
                    <th style="width: 34%;">Nama Lengkap</th>
                    <th style="width: 20%;">NISN</th>
                    <th style="width: 20%;">Nilai Akhir</th>
                    <th style="width: 20%;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($record->siswas as $index => $siswa)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $siswa->user?->name ?? '-' }}</td>
                    <td class="text-center">{{ $siswa->user?->detailUser?->nisn ?? '-' }}</td>
                    <td class="text-center">{{ $siswa->nilai ?? '-' }}</td>
                    <td>{{ $siswa->keterangan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p>Keterangan: *) Diisi dengan (Belum Kompeten), (Cukup Kompeten), (Kompeten) dan (Sangat Kompeten).</p>

        <p>
            Demikian Berita Acara ini dibuat dengan sebenarnya, untuk digunakan sebagaimana mestinya.
        </p>

        <div class="signature">
            <div class="place-date">Ditetapkan di: Sukabumi, {{ $tanggalUji->translatedFormat('d F Y') }}</div>
            <div class="title">Tim Penguji/Asesor PT Suka Teknologi Global</div>

            <div class="signature-block">
                @if ($capPerusahaan)
                <img class="cap" src="{{ $capPerusahaan }}" alt="Cap Perusahaan">
                @endif

                @if ($ttdJafar)
                <img class="ttd" src="{{ $ttdJafar }}" alt="Tanda Tangan">
                @endif

                <div class="name">Jafar Sidik</div>
            </div>
        </div>
    </div>

</body>
<div class="footer">
    @if ($footerBa)
    <img src="{{ $footerBa }}" alt="Footer Berita Acara">
    @endif
</div>

</html>