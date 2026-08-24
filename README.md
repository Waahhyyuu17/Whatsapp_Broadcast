# 📱 WA Blast — Sistem WhatsApp Broadcast Laravel

Sistem broadcast/blast WhatsApp berbasis Laravel dengan fitur **anti-banned** bawaan.
Mendukung personalisasi pesan menggunakan placeholder (nama, nomor RM, poli, dokter, dll)
dan import kontak massal dari Excel/CSV.

---

## ✨ Fitur Utama

- **Broadcast Massal** — kirim pesan ke ratusan kontak sekaligus
- **Personalisasi Pesan** — placeholder `{{nama}}`, `{{nomor_rm}}`, `{{poli}}`, `{{dokter}}`, dll
- **Import Kontak** — dari file Excel (.xlsx) atau CSV
- **Multi Gateway** — Fonnte, Wablas, atau API custom lainnya
- **Template & Variasi** — buat beberapa versi pesan (otomatis dipilih random)
- **Campaign Management** — start, pause, retry failed, progress tracking

### 🛡️ Fitur Anti-Banned / Anti-Block

| Fitur | Deskripsi |
|-------|-----------|
| Random Delay | Jeda 8–25 detik (konfigurasi) antar pesan |
| Batch System | Istirahat 2–5 menit setiap 15 pesan |
| Daily Limit | Maksimal 200 pesan/hari (bisa diatur) |
| Variasi Pesan | Setiap pesan unik — template random + invisible chars |
| Jam Operasional | Hanya kirim di jam 07:00 sampai 16:00 |
| Auto Pause | Otomatis pause jika limit tercapai, lanjut besok |
| Zero-Width Chars | Sisipan karakter tak terlihat agar pesan tidak identik |

---

## 🔧 Persyaratan

- PHP ≥ 8.1
- Composer
- MySQL / MariaDB
- Node.js & NPM (opsional, untuk development)
- Akun gateway WA API (Fonnte / Wablas / lainnya)

---

## 🚀 Langkah-Langkah Instalasi

### 1. Clone / Download Project

```bash
# Jika dari git
git clone <repo-url> wa-blast
cd wa-blast

# Atau extract ZIP kemudian masuk folder
cd wa-blast
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wa_blast
DB_USERNAME=root
DB_PASSWORD=password_anda
```

Buat database:

```sql
CREATE DATABASE wa_blast CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Konfigurasi Gateway WhatsApp

Edit file `.env`, pilih salah satu gateway:

```env
# Pilih gateway: fonnte, wablas, atau custom
WA_GATEWAY=fonnte

# Jika pakai Fonnte
FONNTE_API_URL=https://api.fonnte.com/send
FONNTE_TOKEN=token_fonnte_anda

# Jika pakai Wablas
WABLAS_API_URL=https://pedia.cloud/api/send-message
WABLAS_TOKEN=token_wablas_anda
```

### 6. Konfigurasi Anti-Ban (Opsional)

Setting default sudah aman, tapi bisa disesuaikan di `.env`:

```env
WA_DELAY_MIN=8              # Delay minimum antar pesan (detik)
WA_DELAY_MAX=25             # Delay maksimum antar pesan (detik)
WA_BATCH_SIZE=15            # Jumlah pesan per batch
WA_BATCH_DELAY_MIN=120      # Jeda minimum antar batch (detik)
WA_BATCH_DELAY_MAX=300      # Jeda maksimum antar batch (detik)
WA_DAILY_LIMIT=200          # Maksimum pesan per hari
WA_AUTO_VARIATION=true      # Variasi pesan otomatis
WA_OPERATING_HOUR_START=7   # Jam mulai kirim
WA_OPERATING_HOUR_END=16    # Jam berhenti kirim
```

### 7. Migrasi Database

```bash
php artisan migrate
```

### 8. (Opsional) Isi Data Demo

```bash
php artisan db:seed --class=DemoSeeder
```

### 9. Jalankan Queue Worker

Buka terminal terpisah, jalankan:

```bash
php artisan queue:work --timeout=3600
```

> **Penting:** Queue worker HARUS berjalan agar campaign bisa mengirim pesan.
> Untuk production, gunakan Supervisor agar queue selalu hidup.

### 10. Jalankan Server

```bash
php artisan serve --port=8008
```

Buka browser: **http://localhost:8008**

---

## 📖 Cara Menggunakan

### A. Tambah / Import Kontak

1. Buka menu **Kontak**
2. Klik **Tambah Kontak** (manual) atau **Import Excel/CSV** (massal)
3. Untuk import, siapkan file dengan kolom:
   `nama, no_hp, nomor_rm, alamat, poli, dokter, tanggal_kunjungan, jam_kunjungan, diagnosa, grup`
4. Contoh file CSV ada di `storage/app/imports/contoh_import.csv`

### B. Buat Template Pesan

1. Buka menu **Template**
2. Klik **Buat Template**
3. Tulis pesan dengan placeholder, contoh:

```
Assalamualaikum {{nama}},

Kami mengingatkan jadwal kunjungan Anda:
📋 No RM: {{nomor_rm}}
🏥 Poli: {{poli}}
👨‍⚕️ Dokter: {{dokter}}
📅 Tanggal: {{tanggal_kunjungan}}
⏰ Jam: {{jam_kunjungan}}

Mohon hadir 15 menit sebelum jadwal.
Terima kasih. 🙏
```

4. Tambahkan **Variasi Pesan** (opsional, untuk anti-ban) — tulis ulang pesan yang sama dengan kata-kata berbeda

### C. Buat & Jalankan Campaign

1. Buka menu **Campaign** → **Buat Campaign**
2. Pilih template dan target grup kontak
3. Klik **Buat Campaign**
4. Di halaman detail, klik **Mulai Kirim**
5. Pesan akan terkirim bertahap (anti-ban) — pantau progress di halaman detail
6. Jika ada yang gagal, klik **Kirim Ulang Gagal**

### D. Placeholder yang Tersedia

| Placeholder | Sumber Data |
|-------------|-------------|
| `{{nama}}` | Nama kontak |
| `{{no_hp}}` | Nomor HP |
| `{{nomor_rm}}` | Nomor Rekam Medis |
| `{{alamat}}` | Alamat |
| `{{poli}}` | Poliklinik |
| `{{dokter}}` | Nama dokter |
| `{{tanggal_kunjungan}}` | Tanggal kunjungan |
| `{{jam_kunjungan}}` | Jam kunjungan |
| `{{diagnosa}}` | Diagnosa |
| `{{grup}}` | Grup kontak |
| `{{salam}}` | Sapaan otomatis (Pagi/Siang/Sore/Malam) menyesuaikan jam saat pesan benar-benar terkirim |

---

## 🛡️ Cara Kerja Anti-Ban

Sistem ini menggunakan beberapa strategi agar nomor tidak diblokir oleh Meta/WhatsApp:

1. **Random Delay** — Setiap pesan dikirim dengan jeda acak (8–25 detik default),
   meniru perilaku manusia yang tidak mengirim pesan secara serentak.

2. **Batch System** — Setelah 15 pesan, sistem istirahat 2–5 menit.
   Ini mencegah lonjakan traffic yang mencurigakan.

3. **Variasi Pesan** — Setiap pesan dibuat unik melalui:
   - Template variasi (beberapa versi pesan dipilih random)
   - Zero-width characters disisipkan di posisi random
   - Personalisasi per kontak membuat setiap pesan berbeda

4. **Limit Harian** — Maksimal 200 pesan/hari (bisa diatur).
   Jika tercapai, campaign otomatis di-pause dan dilanjutkan besok.

5. **Jam Operasional** - Pesan hanya dikirim di jam kerja (07:00 sampai 16:00).
   Mengirim pesan di luar jam wajar bisa memicu flag spam.

6. **Auto Pause & Resume** — Campaign otomatis pause di luar jam operasional
   atau saat limit tercapai, dan dijadwalkan ulang otomatis.

---

## ⚙️ Setup Supervisor (Production)

Agar queue worker selalu berjalan di server production:

```ini
# /etc/supervisor/conf.d/wa-blast-worker.conf
[program:wa-blast-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/wa-blast/artisan queue:work --sleep=3 --tries=3 --timeout=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/path/to/wa-blast/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start wa-blast-worker:*
```

---

## 📂 Struktur Project

```
wa-blast/
├── app/
│   ├── Http/Controllers/    # Controller (Dashboard, Contact, Template, Campaign)
│   ├── Models/              # Model (Contact, MessageTemplate, Campaign, dll)
│   ├── Services/            # WhatsAppService (gateway sender)
│   ├── Jobs/                # SendCampaignJob (queue-based sending)
│   └── Imports/             # ContactsImport (Excel/CSV)
├── config/
│   └── whatsapp.php         # Konfigurasi gateway & anti-ban
├── database/
│   ├── migrations/          # Tabel database
│   └── seeders/             # Data demo
├── resources/views/         # Blade templates (UI)
├── routes/web.php           # Routing
└── .env.example             # Template environment
```

---

## 🔑 Mendapatkan API Token

### Fonnte (Rekomendasi)
1. Daftar di [fonnte.com](https://fonnte.com)
2. Hubungkan nomor WhatsApp
3. Salin token dari dashboard
4. Paste ke `FONNTE_TOKEN` di `.env`

### Wablas
1. Daftar di [wablas.com](https://wablas.com)
2. Hubungkan device
3. Salin API key
4. Paste ke `WABLAS_TOKEN` di `.env`

---

## ⚠️ Tips Agar Tidak Kena Ban

1. **Gunakan nomor yang sudah berumur** — hindari nomor baru untuk blast
2. **Mulai pelan** — hari pertama kirim 20–30 pesan, naikkan bertahap
3. **Pastikan kontak sudah menyimpan nomor Anda** — pesan ke nomor yang sudah save lebih aman
4. **Jangan kirim link mencurigakan** — hindari URL shortener atau link spam
5. **Gunakan WhatsApp Business** — lebih tahan ban dibanding WA biasa
6. **Variasikan pesan** — manfaatkan fitur variasi template
7. **Jangan kirim ke nomor tidak aktif** — bersihkan kontak secara berkala

---

## 📄 Lisensi

MIT License — bebas digunakan dan dimodifikasi.
