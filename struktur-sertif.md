# Struktur Sertifikat

- Logo-STG , bisa didapat dari folder public/assets/logo-stg.png
- Text dengan warna biru muda dengan label SERTIFIKAT UJI KOMPETENSI ukuran 18px
- Text dengan warna hitam dengan label CERTIFICATE OF COMPETENCY ASSESSMENT ukuran 18px

- Text nomor sertifikat dengan warna hitam dengan label ${nomor_sertifikat} ukuran 14px
- Text dengan warna hitam dengan label "Dengan ini menyatakan bahwa" ukuran 14px
- Text dengan warna hitam dengan label "This is to certify that" ukuran 14px
- Text dengan warna hitam dengan label ${record->user->name} ukuran 16px dan bold
- Text dengan warna hitam dengan label NISN : ${record->user->nisn} ukuran 14px dan bold

- Text dengan warna hitam dengan label "Telah mengikuti Uji Kompetensi Keahlian"
- Text dengan warna hitam dengan label "Has taken the competency test" ukuran 14px

- Text dengan warna hitam dengan label "Pada kompetensi keahlian" ukuran 14px
- Text dengan warna hitam dengan label "in Competency of" ukuran 14px

- Text dengan warna hitam dengan label ${record->program->nama_program} ukuran 16px
- Text dengan warna hitam dengan label bahasa inggris ${record->program->nama_program} ukuran 16px

- Text dengan warna hitam dengan label "Pada Judul Penugasan" ukuran 14px
- Text dengan warna hitam dengan label "On Assignment" ukuran 14px

- Text dengan warna hitam dengan label ${record->skema} ukuran 16px
- Text dengan warna hitam dengan label bahasa inggris ${record->skema} ukuran 16px

- Text dengan warna hitam dengan label "Dengan Predikat" ukuran 14px
- Text dengan warna hitam dengan label "with achievement level" ukuran 14px

- Text dengan warna hitam dengan label ${record->keterangan} ukuran 16px dan bold

- Text dengan warna hitam dengan label "Sertifikat ini berlaku untuk : 3 (tiga) Tahun" ukuran 14px
- Text dengan warna hitam dengan label "This certificate is valid for : 3 (three) years" ukuran 14px

- Text dengan warna hitam dengan label "Sukabumi, ${record->tanggal_uji->format('d F Y')}" ukuran 14px

- TTD
- Sebelah kiri
    - Text dengan warna hitam dengan label "Atas nama ${record->user->instansi->nama_instansi}" ukuran 14px
    - Text dengan warna hitam dengan label "On behalf of ${record->user->instansi->nama_instansi}" ukuran 14px
    - Beri ruang untuk tanda tangan
    - Text dengan warna hitam dengan label "${record->user->instansi->pimpinan}" ukuran 14px
    - Text dengan warna hitam dengan label Kepala Sekolah / Pimpinan Instansi" ukuran 14px
    - Text dengan warna hitam dengan label "Head of School / Institution Leader" ukuran 14px
- Sebelah kanan
    - Text dengan warna hitam dengan label "PT Suka Teknologi Global" ukuran 14px
    - ruang untuk QRcode yang berisi link untuk verifikasi sertifikat (sudah ada method untuk generate QRcode)
    - Text dengan warna hitam dengan label "JAPAR SIDIK" ukuran 14px dan bold
    - Text dengan warna hitam dengan label "Penguji Eksternal" ukuran 14px
    - Text dengan warna hitam dengan label "External Assessor" ukuran 14px
