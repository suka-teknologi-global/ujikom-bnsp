struktur berita acara 

----------- Header -------------

-- Heading 1 --
Berita Acara
Uji Kompetensi

-- Paragraph --

Pada hari ini, Hari/Tanggal : {waktu_uji} (ambil hari dan tanggal dari data uji kompetensi) Waktu/Pukul : 08.00 WIB s.d 15.00 Bertempat : {instansi.nama} (ambil nama instansi dari data uji kompetensi) telah dilaksanakan Uji Kompetensi Keahlian (UKK) Mandiri pada program keahlian : {ujiKompetensi.program.nama_program} (ambil nama program keahlian dari data uji kompetensi) sebagai berikut : 
Jumlah peserta yang mengikuti : {ujiKompetensi.listSiswaUjikom.count()} (ambil jumlah peserta dari data uji kompetensi)
Jumlah peserta yang dinyatakan kompeten : {jumlah_siswa_kompeten} (ambil jumlah siswa kompeten dari data uji kompetensi) ambil dari scope siswa kompeten yang sudah dibuat di model ListSiswaUjikom
Jumlah peserta yang dinyatakan belum kompeten : {jumlah_siswa_belum_kompeten} (ambil jumlah siswa belum kompeten dari data uji kompetensi) ambil dari scope siswa belum kompeten yang sudah dibuat di model ListSiswaUjikom

--- Bold Text --- 
Dengan rincian sebagai berikut :

----------- Table -------------
| No | Nama Lengkap | NIS | Nilai Akhir | Keterangan |
|----|--------------|-----|-------------|------------|
| 1  | {nama_siswa} | {nisn} | {nilai} | {keterangan} |

Keterangan : Nilai Akhir diambil dari kolom nilai pada table list_siswa_ujikom. Keterangan diambil dari kolom keterangan pada tabel list_siswa_ujikom.

-- Paragraph --
Keterangan : *) Diisi dengan (Cukup Kompeten), (Kompeten) dan ( Sangat Kompeten)

Demikian Berita Acara ini dibuat dengan sebenarnya, untuk digunakan sebagaimana mestinya.

----------- Signature -------------

Ditetapkan di : Sukabumi, {waktu_uji} (ambil tanggal dari data uji kompetensi)
Tim Penguji/Asesor PT Suka Teknologi Global 

Gambar cap stempel perusahaan dan ttd jafar 

-- Heading 2 --
Jafar Sidik 

----------- Footer -------------