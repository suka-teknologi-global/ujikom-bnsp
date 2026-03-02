<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sertifikat Kompetensi</title>
</head>
<body>
    <main>
        <h1 style="text-align: center;">Sertifikat Kompetensi</h1>
        <p style="text-align: center;">Diberikan kepada:</p>
        <h2 style="text-align: center;">{{ $record->user->name }}</h2>
        <p style="text-align: center;">Atas keberhasilannya dalam Uji Kompetensi dengan hasil:</p>
        <table>
            <tr>
                <td>
                    <strong>Pengetahuan:</strong> {{ $record->pengetahuan }}
                </td>
                <td>
                    <strong>Skill:</strong> {{ $record->skill }}
                </td>
            </tr>
        </table>
        <h3 style="text-align: center;">{{ $record->keterangan }}</h3>
        <p style="text-align: center;">Tanggal Uji Kompetensi: {{ $record->created_at->format('d M Y') }}</p>

        <table>
            <tr width="100%">
                <td></td>

                {{-- bagian Penguji --}}
                <td>
                    <p style="text-align: center;">PT Suka Teknologi Global</p>
                    <img src="data:image/png;base64,{{ base64_encode($qrCode) }}" alt="QR Code" style="width: 100px; height: 100px; display: block; margin: 0 auto;">
                    <br><br><br>
                    <p style="text-align: center; font:bold">{{$record->asesor->user->name}}</p>
                    <p>Penguji Ekternal</p>
                    <p><i>External Assessor</i></p>
                </td>
            </tr>
        </table>
    </main>
</body>
</html>