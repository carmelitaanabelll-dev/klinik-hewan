# Antrean klinik hewan
Aplikasi PHP + MySQL untuk pendaftaran kunjungan dan antrean klinik hewan, dengan ringkasan keluhan dan usulan urgensi dari AI (OmniRoute).

## Cara menjalankan
1. Import `sql/schema.sql` ke MySQL.
2. Salin `config.example.php` menjadi `config.php`, isi data MySQL, API key, dan nama model.
3. Buat akun petugas: `php tools/create_user.php nama_pengguna kata_sandi`.
4. Buka `index.html` lewat Apache (misalnya `http://localhost/klinik/index.html`).

Dokumen: `KEBUTUHAN.md` (daftar kebutuhan), `ENDPOINT.md` (daftar endpoint).
`config.php` tidak disertakan karena berisi API key.
