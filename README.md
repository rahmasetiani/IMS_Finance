# 📌 IMS Finance – Aplikasi Perhitungan Kredit & Denda

## 1. Deskripsi
IMS Finance adalah aplikasi berbasis website yang digunakan untuk menghitung:
- Angsuran kredit bulanan.
- Total angsuran yang sudah jatuh tempo sampai tanggal tertentu.
- Denda keterlambatan berdasarkan persentase per hari.

Aplikasi ini dibuat untuk membantu proses perhitungan cicilan dan denda secara otomatis, dengan studi kasus pembelian mobil oleh klien bernama **Pak Sugus**.

---

## 2. Teknologi
- **Bahasa Pemrograman**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS, (Bootstrap opsional)
- **Server**: Apache / XAMPP

---

## 3. Struktur Folder
db/
├── config.php # Koneksi database
└── ims_finance.sql # Struktur & data awal

pages/
├── model/ # Logika & perhitungan
│ ├── data_otomatis.php
│ ├── denda.php
│ ├── kredit.php
│ └── total_angsuran.php
└── view/ # Tampilan web
├── dashboard_otomatis.php
├── denda.php
├── footer.php
├── header.php
├── kredit.php
└── total_angsuran.php

index.php # Entry point aplikasi

---

## 4. Fitur
1. **Hitung Kredit Bulanan**
   - Input: Nama client, OTR, jangka waktu.
   - Output: Angsuran per bulan.

2. **Hitung Total Jatuh Tempo**
   - Input: Kontrak No, Nama Client.
   - Output: Total angsuran yang sudah jatuh tempo sampai tanggal tertentu.

3. **Hitung Denda**
   - Input: Kontrak No, Nama Client, bulan terakhir terbayar, tanggal sekarang.
   - Output: Hari keterlambatan & total denda.

4. **Dashboard Otomatis**
   - Menampilkan data angsuran & denda klien secara otomatis. client Sugus. 

---
