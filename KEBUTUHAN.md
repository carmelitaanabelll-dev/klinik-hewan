# Daftar kebutuhan: aplikasi antrean klinik hewan

## Dibuat
| Kode | Kebutuhan | Sumber di percakapan |
|---|---|---|
| K1 | Data hewan: nama, jenis, umur, nama pemilik, nomor HP pemilik | "Nomor HP itu penting, Milo ada 7" |
| K2 | Cari pasien lama dengan nama hewan atau nomor HP pemilik | "Pakai nomor HP pemilik juga harus bisa" |
| K3 | Riwayat kunjungan per hewan: tanggal, keluhan, status selesai/tidak | "Tanggal berapa, keluhannya apa, selesai atau tidak" |
| K4 | Daftarkan kunjungan dengan keluhan | alur pendaftaran |
| K5 | Antrean: darurat paling atas, sisanya urutan datang (sedang dan ringan tidak saling menyalip) | keputusan akhir Peter dan Steve |
| K6 | Tingkat urgensi rendah/sedang/darurat terlihat di layar antrean | "Lisan sering kelewat, harus kelihatan di layar" |
| K7 | AI meringkas keluhan jadi 1-2 kalimat dan mengusulkan urgensi | "Usul saja" |
| K8 | Urgensi usulan AI dapat diubah petugas/dokter | "Saya tidak mau mesin yang memutuskan" |
| K9 | AI dilarang memberi diagnosis dan menyebut obat | pesan dokter |
| K10 | Jika AI gagal: tampilkan pesan, pendaftaran tetap jalan, urgensi diisi manual | "Jangan sampai pendaftaran berhenti" |
| K11 | Status kunjungan: menunggu, diperiksa, selesai (+ batal), diubah dari layar antrean | alur setelah periksa |
| K12 | Kunjungan selesai/batal tidak tampil di antrean | idem |
| K13 | Kunjungan tidak dapat dihapus, hanya ditandai batal dan tetap di riwayat | kasus pemilik "tidak pernah datang" |
| K14 | Login petugas (nama pengguna + kata sandi); pemilik hewan bukan pengguna | bagian akhir |
| K15 | Tidak memakai kata sandi lemah/bawaan (min. 8 karakter, disimpan sebagai hash) | "jangan klinik 123" |

## Tidak dibuat (dibatalkan atau ditunda)
- Pembayaran QR, struk, laporan keuangan: tetap di mesin kasir.
- WhatsApp otomatis: ditunda ke tahap berikutnya.
- Hapus kunjungan: diganti status batal.
- Akun/login untuk pemilik hewan.
