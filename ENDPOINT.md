# Daftar endpoint
Alamat dasar: `api.php/...`. Semua JSON. Selain `login`, wajib sudah masuk (jika tidak: 401).

| Metode | Alamat | Fungsi |
|---|---|---|
| POST | `/login` | Masuk |
| POST | `/logout` | Keluar |
| GET | `/pets?q=milo` | Cari hewan lewat nama hewan/pemilik/nomor HP |
| POST | `/pets` | Tambah hewan |
| GET | `/pets/{id}` | Detail hewan + riwayat kunjungan |
| POST | `/visits` | Daftarkan kunjungan |
| PATCH | `/visits/{id}` | Ubah status dan/atau urgensi |
| DELETE | `/visits/{id}` | Selalu 405 (kunjungan tidak boleh dihapus) |
| GET | `/queue` | Antrean (menunggu/diperiksa), darurat dulu lalu urutan datang |
| POST | `/ai/triage` | Ringkasan + usulan urgensi dari AI (tidak menyimpan apa pun) |

## Contoh
`POST /login` `{"username":"steve","password":"rahasia123"}` → `{"ok":true,"username":"steve"}`

`POST /pets` `{"name":"Milo","species":"kucing","age_years":2,"owner_name":"Budi","owner_phone":"0812-3456-7890"}` → `201 {"id":8}`

`POST /ai/triage` `{"complaint":"Dok, si Mochi dari kemarin lemes. Tadi pagi muntah, habis makan ikan tetangga."}`
→ `{"summary":"Mochi lemas sejak kemarin dan muntah tadi pagi setelah makan ikan.","urgency":"sedang","source":"ai"}`
Jika AI gagal → `503 {"error":"AI sedang tidak bisa dipakai. ...","manual":true}`

`POST /visits` `{"pet_id":8,"complaint":"...","summary":"...","urgency":"sedang","urgency_source":"ai"}` → `201 {"id":15}`

`PATCH /visits/15` `{"status":"selesai"}` atau `{"urgency":"darurat"}` → `{"ok":true}`

`GET /queue` → `[{"id":15,"urgency":"darurat","status":"menunggu","name":"Rex","species":"anjing","owner_name":"Dina","summary":"...",...}]`
