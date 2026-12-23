<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sertifikat Kompetensi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        
        /* ada blanko*/
        /*body {*/
        /*    font-family: 'DejaVu Sans', sans-serif;*/
        /*    font-size: 20px;*/
        /*    color: #000000;*/
        /*    width: 210mm;*/
        /*    height: 297mm;*/
        /*}*/
        
        
         /*tidak ada blanko */
        body {
    font-family: 'DejaVu Sans', sans-serif;
    font-size: 20px;
    color: #000000;
    width: 210mm;
    height: 297mm;
    background-color: #ffffff; 
}

        .page-wrapper {
            position: relative;
            width: 210mm;
            height: 297mm;
            overflow: hidden;
        }

        .border-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 210mm;
            height: 297mm;
            z-index: 0;
        }

        .content {
            position: relative;
            z-index: 1;
            top: 13.5em;
            padding: 18mm 12mm;
            text-align: center;
        }

        .logo {
            display: block;
            margin: 0 auto 4mm auto;
            height: 32mm;
        }

        .title-main {
            font-size: 28px;
            font-weight: bold;
            color: #3399CC;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .title-sub {
            font-size: 28px;
            font-weight: bold;
            color: #3399CC;
            letter-spacing: 1px;
            margin-bottom: 6mm;
        }

        .divider {
            border: none;
            border-top: 1.5px solid #9B1C1C;
            margin: 3mm auto;
            width: 80%;
        }

        .nomor-sertifikat {
            font-size: 20px;
            color: #000000;
            margin-bottom: 2mm;
        }

        .intro-text {
            font-size: 20px;
            color: #000000;
            margin-bottom: 1px;
        }

        .intro-text-i {
            font-size: 20px;
            color: #000000;
            font-style: italic;
            margin-bottom: 5mm;
        }

        .peserta-name {
            font-size: 24px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 2px;
        }

        .peserta-nisn {
            font-size: 20px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 5mm;
        }

        .section-label {
            font-size: 16px;
            color: #000000;
            margin-bottom: 1px;
        }

        .section-label-i {
            font-size: 16px;
            color: #000000;
            font-style: italic;
            margin-bottom: 3mm;
        }

        .section-value {
            font-size: 16px;
            color: #000000;
            margin-bottom: 1px;
        }

        .predikat-label {
            font-size: 16px;
            color: #000000;
            margin-bottom: 1px;
        }

        .predikat-label-i {
            font-size: 16px;
            color: #000000;
            font-style: italic;
            margin-bottom: 3mm;
        }

        .predikat-value {
            font-size: 24px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 5mm;
        }

        .validity-text {
            font-size: 16px;
            color: #000000;
            margin-bottom: 1px;
        }

        .validity-text-i {
            font-size: 16px;
            color: #000000;
            font-style: italic;
            margin-bottom: 4mm;
        }

        .tanggal-text {
            font-size: 16px;
            color: #000000;
            margin-bottom: 5mm;
        }

        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2mm;
        }

        .ttd-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            padding: 0 4mm;
        }

        .ttd-right-col {
            text-align: right;
            padding-right: 8mm;
        }

        .ttd-signature-cell {
            min-height: 20mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
        }

        .ttd-right-col .ttd-signature-cell {
            align-items: flex-end;
        }

        .ttd-label {
            font-size: 16px;
            color: #000000;
            margin-bottom: 1px;
        }

        .ttd-label-i {
            font-size: 16px;
            color: #000000;
            font-style: italic;
            margin-bottom: 12mm;
        }

        .ttd-name {
            font-size: 16px;
            font-weight: bold;
            color: #000000;
            padding-top: 2mm;
            margin-bottom: 1px;
        }

        .ttd-role {
            font-size: 16px;
            color: #000000;
            margin-bottom: 1px;
        }

        .ttd-role-i {
            font-size: 16px;
            color: #000000;
            font-style: italic;
        }

        .qr-code {
            display: block;
            margin: 0 auto 2mm auto;
            width: 22mm;
            height: 22mm;
        }

        .signature-block {
            width: 45mm;
            height: 5mm;
            position: relative;
            margin: 0 auto;
        }

        .signature-image {
            position: absolute;
            inset: 0;
            width: 45mm;
            max-height: 28mm;
            height: auto;
            object-fit: contain;
            image-rendering: auto;
            top: -18mm;
        }

        .signature-space {
            width: 45mm;
            height: 28mm;
            margin: 0 auto;
        }

        .qr-center-cell {
            text-align: center;
            padding-top: 2mm;
        }

        .qr-center-cell {
            text-align: center;
            padding-top: 2mm;
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        {{-- Border / Bingkai latar --}}
        <!--<img src="{{ public_path('bingkai-sertificate/cover-sertif-2-removebg-preview.png') }}" class="border-bg"-->
        <!--    alt="">-->
        <div class="content">

            {{-- Logo --}}
            {{-- <img src="{{ public_path('assets/logo-stg.png') }}" class="logo" alt="Logo STG"> --}}

            {{-- Judul --}}
            {{-- <p class="title-main">SERTIFIKAT UJI KOMPETENSI</p>
            <p class="title-sub">CERTIFICATE OF COMPETENCY ASSESSMENT</p> --}}

            {{-- Nomor Sertifikat --}}
            <p class="nomor-sertifikat">
                No: {{ $record->nomor_sertifikat ?? '-' }}
            </p>

            {{-- Intro --}}
            <p class="intro-text">Dengan ini menyatakan bahwa</p>
            <p class="intro-text-i">This is to certify that</p>

            {{-- Nama Peserta --}}
            <p class="peserta-name">{{ strtoupper($record->user->name) }}</p>
            <p class="peserta-nisn">NISN : {{ $record->user->detailUser->nisn ?? '-' }}</p>

            {{-- Telah mengikuti --}}
            <p class="section-label">Telah mengikuti Uji Kompetensi Keahlian</p>
            <p class="section-label-i">Has taken the competency test</p>

            {{-- Pada Kompetensi Keahlian --}}
            <p class="section-label">Pada kompetensi keahlian</p>
            <p class="section-label-i">in Competency of</p>

            <p class="section-value">{{ $record->ujiKompetensi->program->nama_program ?? '-' }}</p>
            <p class="section-value" style="margin-bottom: 5mm;">
                <em>{{ $record->ujiKompetensi->program->nama_program_in_en ?? '-' }}</em>
            </p>

            {{-- Judul Penugasan --}}
            <p class="section-label">Pada Judul Penugasan</p>
            <p class="section-label-i">On Assignment</p>

            <p class="section-value">{{ $record->ujiKompetensi->skema ?? '-' }}</p>
            <p class="section-value" style="margin-bottom: 5mm;">
                <em>{{ $record->ujiKompetensi->skema_in_en ?? '-' }}</em>
            </p>

            {{-- Predikat --}}
            <p class="predikat-label">Dengan Predikat</p>
            <p class="predikat-label-i">with achievement level</p>
            <p class="predikat-value">{{ Str::upper($record->keterangan) ?? '-' }}</p>
            <!--<p class="predikat-value">BELUM KOMPETETEN</p>-->

            {{-- Tanggal --}}
            @php
                \Carbon\Carbon::setLocale('id');
                $tanggalUji = $record->ujiKompetensi->waktu_uji ?? $record->created_at;
                $tanggalFormatted = $tanggalUji
                    ? $tanggalUji->translatedFormat('d F Y')
                    : $record->created_at->translatedFormat('d F Y');
            @endphp
            <p class="tanggal-text">
                Sukabumi, {{ $tanggalFormatted }}
            </p>

            <table class="ttd-table">
                <tr>
                    <td>
                        <div class="ttd-signature-cell">
                            <div>
                                <p class="ttd-label">Atas nama
                                    {{ $record->ujiKompetensi->instansi->nama_instansi ?? '-' }}</p>
                                <p class="ttd-label-i">On behalf of
                                    {{ $record->ujiKompetensi->instansi->nama_instansi ?? '-' }}</p>
                            </div>
                            <div class="signature-block"></div>
                        </div>
                        <p class="ttd-name">{{ $record->ujiKompetensi->instansi->pimpinan ?? '-' }}</p>
                        <p class="ttd-role">Kepala Sekolah / Pimpinan Instansi</p>
                        <p class="ttd-role-i">Head of School / Institution Leader</p>
                    </td>

                    <td class="ttd-right-col">
                        <div class="ttd-signature-cell">
                            <div>
                                <p class="ttd-label">PT Suka Teknologi Global</p>
                                <p class="ttd-label-i">&nbsp;</p>
                            </div>
                            <div class="signature-block">
                                @if ($tandaTanganAssesor)
                                    <img src="{{ $tandaTanganAssesor }}" class="signature-image"
                                        alt="Tanda Tangan Assesor">
                                @else
                                    <div class="signature-space"></div>
                                @endif
                            </div>
                        </div>
                        <p class="ttd-name">{{ $record->asesors->user->name }}</p>
                        <p class="ttd-role">Penguji Eksternal</p>
                        <p class="ttd-role-i">External Assessor</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="qr-center-cell">
                        <img src="data:image/png;base64,{{ base64_encode($qrCode) }}" class="qr-code"
                            alt="QR Sertifikat">
                    </td>
                </tr>
            </table>

        </div>
    </div>
</body>

</html>
