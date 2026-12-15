# mpredator23.github.io

Situs portofolio pribadi **Miftahul Ulum, S.Kom.** — Sarjana Sistem Informasi,
Universitas Sains dan Teknologi Indonesia.

Dibangun dengan HTML, CSS, dan JavaScript murni tanpa *build step*.
Di-hosting melalui GitHub Pages.

## Struktur

```
.
├── index.html                      # halaman utama
├── projects/
│   └── smart-hajj-monitor.html     # studi kasus proyek skripsi
├── assets/
│   ├── css/style.css               # gaya halaman utama
│   ├── css/case.css                # gaya halaman studi kasus
│   ├── js/main.js                  # navigasi & animasi scroll
│   ├── img/                        # logo, favicon, banner
│   ├── img/screenshots/            # tangkapan layar aplikasi
│   ├── abstrak.pdf                 # abstrak skripsi
│   └── CV_Miftahul_Ulum.pdf        # curriculum vitae
├── robots.txt                      # mengizinkan mesin pencari & AI, menunjuk sitemap
├── sitemap.xml                     # peta situs
├── llms.txt                        # ringkasan situs untuk AI (llmstxt.org)
├── llms-full.txt                   # teks lengkap situs untuk AI
├── 404.html                        # halaman tidak ditemukan (noindex)
└── .nojekyll                       # menonaktifkan pemrosesan Jekyll
```

## Konvensi kartu sertifikat (`sertifikasi.html`)

- Kartu terbaru selalu di paling atas.
- Gunakan pola `article.edu-card` (lihat komentar TEMPLATE di `sertifikasi.html`).
- Badge: `Lulus · YYYY` untuk pelatihan, `Selesai · YYYY` untuk magang/program.
- Isi `edu-thesis`: program → tanggal → durasi → nomor sertifikat, masing-masing di baris terpisah (`<br>`).
- Tampilkan nomor sertifikat saja; jangan NIM, tanda tangan, atau data pribadi.
- Setiap menambah kartu, perbarui `description` dan `og:description` di `<head>`.

## Menjalankan secara lokal

Cukup buka `index.html` di peramban, atau jalankan server statis:

```bash
python -m http.server 8000
```

lalu akses <http://localhost:8000>.

## Lisensi

Kode situs ini bebas digunakan. Isi, teks, dan gambar adalah milik penulis.
