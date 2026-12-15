# PRD — Website Rental Mobil Modern

> **Status:** Draft v1.0 · **Tanggal:** 11 Desember 2026
> **Referensi:** [salsarentcar.co.id](https://www.salsarentcar.co.id/)
> **Catatan:** Nama brand, kota operasional, dan harga memakai placeholder `[...]`. Ganti sesuai bisnis Anda.

---

## 1. Ringkasan Produk

Website rental mobil untuk wilayah **[Kota/Pulau]** yang menawarkan sewa **lepas kunci (self-drive)** dan **dengan sopir**, termasuk antar-jemput bandara/pelabuhan. Fokusnya: tampilan modern, informasi harga transparan, dan alur pemesanan yang cepat dari ponsel.

### 1.1 Latar Belakang

Situs referensi sudah kuat di sisi SEO lokal dan kepercayaan (testimoni, jumlah armada, Google Review), tetapi punya keterbatasan yang bisa diperbaiki:

| Temuan di situs referensi | Dampak ke pengguna | Peluang perbaikan |
|---|---|---|
| Semua tombol "Sewa" langsung ke WhatsApp | Pengguna harus mengetik ulang tanggal, lokasi, dan unit | Form booking terstruktur, lalu kirim ringkasan ke WhatsApp |
| Tidak ada filter dan pencarian armada | Sulit membandingkan unit | Filter by tipe, kapasitas, transmisi, harga |
| Harga tersebar di beberapa bagian halaman | Pengguna sulit membandingkan paket | Halaman armada dengan harga per paket yang konsisten |
| Ketersediaan unit tidak terlihat | Harus bertanya dulu ke admin | Cek ketersediaan berdasarkan tanggal |
| Halaman panjang, padat teks (didorong SEO) | Terasa berat, terutama di mobile | Struktur visual ringkas, detail SEO dipindah ke bagian bawah dan blog |
| Tampilan berbasis template WordPress/Elementor | Kurang berkarakter | Desain sistem kustom, performa lebih cepat |

### 1.2 Tujuan Bisnis

1. Menaikkan konversi dari pengunjung menjadi permintaan booking.
2. Mengurangi beban admin untuk pertanyaan berulang (harga, syarat, ketersediaan).
3. Membangun brand yang terlihat profesional dan tepercaya.
4. Meraih peringkat organik untuk kata kunci lokal (contoh: "rental mobil [kota]", "sewa mobil lepas kunci [kota]").

### 1.3 Metrik Keberhasilan (target 3 bulan setelah rilis)

| Metrik | Target |
|---|---|
| Konversi pengunjung → booking/inquiry | ≥ 4% |
| Lighthouse Performance (mobile) | ≥ 90 |
| LCP (Largest Contentful Paint) | < 2,5 detik |
| Waktu mengisi form booking | < 90 detik |
| Rasio pengunjung mobile yang menyelesaikan booking | ≥ 70% dari rasio desktop |
| Bounce rate halaman beranda | < 55% |

---

## 2. Target Pengguna

| Persona | Kebutuhan | Preferensi layanan |
|---|---|---|
| **Wisatawan** (individu/keluarga) | Mobil nyaman, paham rute, dijemput di bandara/pelabuhan | Dengan sopir, MPV/SUV |
| **Pelaku bisnis / korporat** | Tepat waktu, mobil bersih, invoice | Dengan sopir, sedan/premium, kontrak bulanan |
| **Warga lokal** | Harga terjangkau, fleksibel, bebas mengatur perjalanan | Lepas kunci, city car/MPV |
| **Acara khusus** (pernikahan, rombongan) | Mobil mewah, bus/minibus, paket | Wedding car, Hiace, bus |

---

## 3. Ruang Lingkup

### 3.1 MVP (Fase 1)

- Beranda dengan pencarian cepat
- Katalog armada dengan filter dan halaman detail unit
- Form booking dan konfirmasi ke WhatsApp
- Halaman harga, layanan, syarat & ketentuan, FAQ, kontak
- Testimoni, blog/artikel, SEO teknis dasar
- Panel admin sederhana untuk kelola armada, harga, dan booking masuk

### 3.2 Fase 2

- Kalender ketersediaan real-time per unit
- Pembayaran online (DP/pelunasan)
- Akun pelanggan dan riwayat pesanan
- Kode promo dan sistem membership
- Multi-bahasa (ID/EN)

### 3.3 Di Luar Lingkup (saat ini)

- Aplikasi mobile native
- GPS tracking armada
- Marketplace multi-vendor

---

## 4. Struktur Halaman (Sitemap)

```
/                         Beranda
/armada                   Katalog armada (filter + pencarian)
/armada/[slug]            Detail unit
/layanan/lepas-kunci      Layanan lepas kunci
/layanan/dengan-sopir     Layanan dengan sopir
/layanan/antar-jemput-bandara
/layanan/wedding-car
/layanan/korporat         Sewa bulanan/tahunan
/harga                    Daftar harga lengkap
/booking                  Form pemesanan
/tentang                  Tentang kami
/blog                     Artikel
/blog/[slug]              Detail artikel
/faq                      Pertanyaan umum
/syarat-ketentuan         S&K
/kebijakan-privasi        Kebijakan privasi
/kontak                   Kontak & lokasi
```

---

## 5. Kebutuhan Fungsional

### 5.1 Beranda

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-001 | Hero dengan headline jelas, foto armada berkualitas tinggi, dan **widget pencarian cepat** (jenis layanan, lokasi jemput, tanggal & jam mulai, durasi) | Must |
| FR-002 | Bagian "Armada Populer" (6–8 unit) dengan harga mulai dari dan tombol Pesan | Must |
| FR-003 | Bagian pilihan layanan: Lepas Kunci, Dengan Sopir, Bandara, Wedding, Korporat | Must |
| FR-004 | Bagian keunggulan (unit terawat, antar ke lokasi, layanan 24 jam, harga jelas) | Must |
| FR-005 | Statistik kepercayaan: tahun beroperasi, jumlah armada, jumlah pelanggan, rating Google | Should |
| FR-006 | Alur pemesanan 4 langkah (visual ringkas) | Should |
| FR-007 | Testimoni pelanggan (carousel, tautan ke Google Review) | Should |
| FR-008 | Preview 3 artikel terbaru | Could |
| FR-009 | FAQ ringkas (accordion, 5–6 pertanyaan) | Must |
| FR-010 | CTA penutup + peta lokasi | Must |

### 5.2 Katalog Armada

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-020 | Tampilan grid kartu unit: foto, nama, tipe, kapasitas, transmisi, harga mulai dari | Must |
| FR-021 | Filter: tipe (city car, MPV, SUV, premium, van, bus), kapasitas penumpang, transmisi, rentang harga, jenis layanan | Must |
| FR-022 | Sorting: harga terendah/tertinggi, terpopuler | Should |
| FR-023 | Pencarian teks berdasarkan nama unit | Should |
| FR-024 | Label status: "Tersedia", "Terbatas", "Penuh" pada tanggal terpilih (Fase 2: real-time) | Could |
| FR-025 | Bandingkan hingga 3 unit berdampingan | Could |

### 5.3 Detail Unit

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-030 | Galeri foto (eksterior, interior, bagasi) dengan lightbox | Must |
| FR-031 | Spesifikasi: kapasitas, transmisi, bahan bakar, bagasi, fitur (AC, USB, dll.) | Must |
| FR-032 | Tabel harga per paket (12 jam, 24 jam, mingguan, bulanan) untuk lepas kunci dan dengan sopir | Must |
| FR-033 | Penjelasan jelas apa yang **termasuk** dan **tidak termasuk** (BBM, sopir, parkir, tol) | Must |
| FR-034 | Tombol sticky "Pesan Sekarang" di mobile | Must |
| FR-035 | Rekomendasi unit serupa | Should |
| FR-036 | Skema `Product`/`Offer` untuk SEO | Should |

### 5.4 Booking

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-040 | Form multi-langkah: (1) pilih layanan & unit, (2) tanggal/jam & lokasi jemput/antar, (3) data kontak | Must |
| FR-041 | Estimasi harga otomatis berdasarkan unit, layanan, dan durasi | Must |
| FR-042 | Field khusus bandara/pelabuhan: nomor penerbangan atau jadwal kapal | Should |
| FR-043 | Unggah foto KTP/SIM (khusus lepas kunci) atau instruksi mengirim via WhatsApp | Should |
| FR-044 | Setelah submit: halaman konfirmasi + tombol **"Lanjutkan di WhatsApp"** dengan pesan yang sudah terisi otomatis | Must |
| FR-045 | Notifikasi booking baru ke admin (email dan/atau WhatsApp) | Must |
| FR-046 | Validasi form, simpan draf di sisi klien, pesan error yang jelas | Must |
| FR-047 | Pembayaran DP online (Fase 2) | Could |

### 5.5 Konten & Halaman Pendukung

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-050 | Halaman harga dengan tabel yang bisa difilter dan tanggal "diperbarui" | Must |
| FR-051 | Halaman S&K: dokumen, area pakai, BBM, keterlambatan, deposit | Must |
| FR-052 | FAQ dengan skema `FAQPage` | Must |
| FR-053 | Blog dengan kategori, tag, dan artikel terkait | Should |
| FR-054 | Halaman kontak: alamat, jam layanan, peta, tombol WhatsApp/telepon/email | Must |
| FR-055 | Tombol WhatsApp melayang (floating) di semua halaman | Must |

### 5.6 Panel Admin

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-060 | Login admin dengan autentikasi aman | Must |
| FR-061 | CRUD armada: nama, foto, spesifikasi, harga, status aktif | Must |
| FR-062 | Daftar booking masuk dengan status (Baru, Dikonfirmasi, Berjalan, Selesai, Batal) | Must |
| FR-063 | Kelola testimoni, FAQ, dan artikel | Should |
| FR-064 | Blokir tanggal / tandai unit tidak tersedia | Should |
| FR-065 | Ekspor data booking (CSV) | Could |

---

## 6. Kebutuhan Non-Fungsional

| Area | Kebutuhan |
|---|---|
| **Performa** | LCP < 2,5 dtk, CLS < 0,1, INP < 200 ms di jaringan 4G. Gambar WebP/AVIF, lazy loading, font subset |
| **Responsif** | Mobile-first (≥ 70% trafik diperkirakan dari ponsel). Breakpoint: 360, 768, 1024, 1280 |
| **Aksesibilitas** | WCAG 2.1 AA: kontras warna, navigasi keyboard, teks alternatif gambar, label form |
| **SEO** | Server-side rendering/static generation, URL bersih, sitemap.xml, robots.txt, canonical, Open Graph, schema (`LocalBusiness`, `Product`, `FAQPage`, `BreadcrumbList`) |
| **Keamanan** | HTTPS, proteksi spam (reCAPTCHA/Turnstile), validasi input, rate limiting, dokumen identitas dienkripsi dan dibatasi aksesnya |
| **Privasi** | Kebijakan privasi sesuai UU PDP; persetujuan eksplisit untuk data pribadi |
| **Keandalan** | Uptime ≥ 99,5%, backup basis data harian |
| **Analitik** | GA4 + event: klik WhatsApp, mulai form, submit booking, lihat unit |

---

## 7. Arah Desain

### 7.1 Prinsip

1. **Bersih dan lapang**: whitespace luas, hierarki tipografi tegas.
2. **Foto sebagai bintang**: foto unit resolusi tinggi, konsisten (latar, sudut, pencahayaan).
3. **Satu aksi utama per layar**: CTA jelas ("Cek Ketersediaan" / "Pesan").
4. **Harga transparan**: selalu tampilkan apa yang termasuk.
5. **Cepat di mobile**: tombol besar, form ringkas, bottom bar CTA.

### 7.2 Gaya Visual (usulan)

| Elemen | Arahan |
|---|---|
| Warna | Netral gelap/terang sebagai dasar + **satu warna aksen** berani (mis. biru elektrik atau oranye). Dukungan mode terang & gelap opsional |
| Tipografi | Sans-serif modern (mis. Inter, Plus Jakarta Sans, atau Manrope); heading tebal, body 16px+ |
| Komponen | Kartu dengan sudut membulat (12–16px), bayangan halus, ikon garis konsisten |
| Layout | Grid 12 kolom, section dengan jarak vertikal lapang |
| Gerak | Transisi halus (150–300 ms), hover/focus state jelas; hormati `prefers-reduced-motion` |
| Gambar | Hero video/foto sinematik ringan, galeri unit dengan zoom |

### 7.3 Komponen Kunci

- Navbar sticky dengan CTA "Pesan"
- Widget pencarian (hero)
- Kartu armada dengan badge (Populer, Hemat, Premium)
- Tabel harga responsif (berubah jadi kartu di mobile)
- Stepper booking
- Bottom bar sticky di mobile (harga + tombol Pesan)
- Floating button WhatsApp

---

## 8. Alur Pengguna Utama

**A. Wisatawan memesan dengan sopir**

1. Masuk dari Google → beranda
2. Isi widget: layanan "Dengan Sopir", lokasi, tanggal
3. Pilih unit dari hasil → lihat detail dan harga
4. Isi form (kontak, nomor penerbangan)
5. Lihat ringkasan + estimasi → kirim
6. Dialihkan ke WhatsApp dengan pesan terisi otomatis → admin konfirmasi

**B. Warga lokal menyewa lepas kunci**

1. Buka `/armada` → filter "Lepas Kunci" + "City Car"
2. Bandingkan harga → buka detail
3. Cek syarat dokumen → booking
4. Kirim foto KTP/SIM via WhatsApp atau unggah di form
5. Admin konfirmasi, DP, mobil diantar

---

## 9. Model Data (Garis Besar)

| Entitas | Atribut utama |
|---|---|
| **Vehicle** | id, slug, nama, merek, tipe, kapasitas, transmisi, bahan bakar, fitur[], foto[], status_aktif |
| **Pricing** | vehicle_id, jenis_layanan (self_drive/with_driver), paket (12j/24j/mingguan/bulanan), harga, termasuk[], tidak_termasuk[] |
| **Booking** | id, vehicle_id, layanan, tgl_mulai, tgl_selesai, lokasi_jemput, lokasi_kembali, info_perjalanan, nama, telepon, email, catatan, status, estimasi_harga, created_at |
| **Testimonial** | id, nama, rating, teks, sumber, tanggal |
| **Article** | id, slug, judul, ringkasan, isi, kategori, gambar, tgl_terbit |
| **FAQ** | id, pertanyaan, jawaban, urutan |
| **BlockedDate** | vehicle_id, tgl_mulai, tgl_selesai, alasan |

---

## 10. Usulan Tech Stack

| Lapisan | Opsi yang disarankan | Alasan |
|---|---|---|
| Frontend | **Next.js** (React) + Tailwind CSS | SSR/SSG untuk SEO, performa baik, ekosistem besar |
| CMS/Admin | Headless CMS (Sanity/Strapi/Payload) **atau** panel admin kustom | Pemilik bisa kelola armada dan artikel tanpa coding |
| Basis data | PostgreSQL (mis. Supabase/Neon) | Relasional, cocok untuk booking dan ketersediaan |
| Penyimpanan gambar | Cloudinary / S3 + CDN | Optimasi gambar otomatis |
| Hosting | Vercel / Cloudflare Pages | Deploy cepat, CDN global |
| Notifikasi | Email (Resend) + WhatsApp link/API | Notifikasi admin dan pelanggan |
| Pembayaran (Fase 2) | Midtrans / Xendit | Metode lokal (VA, QRIS, e-wallet) |
| Analitik | GA4 + Search Console | Pantau konversi dan SEO |

> Alternatif jika tanpa pengembang: **WordPress + tema/bangun ulang dengan blok modern** atau **Webflow**. Trade-off: lebih cepat jadi, tetapi kustomisasi booking dan performa lebih terbatas.

---

## 11. Strategi SEO

- Satu halaman per unit dan per layanan dengan judul dan meta unik (pola: `Rental Mobil [Unit] [Kota] — Lepas Kunci & Sopir`).
- Halaman khusus bandara, pelabuhan, wedding, dan korporat.
- Blog: panduan wisata, perbandingan lepas kunci vs sopir, tips sewa, promo musiman.
- Google Business Profile terhubung, NAP (nama, alamat, telepon) konsisten.
- Struktur heading rapi (satu H1 per halaman), internal linking antar unit/layanan/artikel.
- Konten SEO panjang ditempatkan **di bawah** konten utama agar halaman tetap ringkas di atas lipatan.

---

## 12. Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Data ketersediaan tidak akurat | Double booking | Konfirmasi manual oleh admin di MVP; kalender real-time di Fase 2 |
| Harga di website tidak sinkron dengan kondisi lapangan | Komplain pelanggan | Satu sumber data harga di admin; tampilkan tanggal "diperbarui" |
| Foto unit berkualitas rendah | Kesan kurang profesional | Jadwalkan sesi foto standar sebelum launch |
| Data KTP/SIM bocor | Risiko hukum dan reputasi | Enkripsi, akses terbatas, kebijakan retensi; atau tetap via WhatsApp |
| Pengguna lebih nyaman WhatsApp ketimbang form | Konversi form rendah | Selalu sediakan jalur WhatsApp langsung di samping form |
| Kehilangan peringkat SEO saat migrasi (jika sudah punya situs) | Trafik turun | Redirect 301, pertahankan URL penting |

---

## 13. Rencana Rilis

| Fase | Durasi estimasi | Output |
|---|---|---|
| **0. Discovery** | 1 minggu | Finalisasi konten, daftar armada & harga, aset foto, brand |
| **1. Desain** | 2 minggu | Wireframe, design system, mockup beranda/katalog/detail/booking |
| **2. Pengembangan MVP** | 4–5 minggu | Frontend, admin, form booking, integrasi WhatsApp |
| **3. QA & Konten** | 1 minggu | Uji perangkat, performa, aksesibilitas, isi konten |
| **4. Launch** | 1 minggu | Go-live, pemantauan, Search Console |
| **5. Fase 2** | Menyusul | Kalender real-time, pembayaran, akun, promo |

---

## 14. Pertanyaan Terbuka

1. Nama brand, logo, dan warna identitas yang sudah ada?
2. Kota/area operasional dan area penjemputan (bandara, pelabuhan, hotel)?
3. Daftar armada dan harga final per paket?
4. Apakah sudah punya foto unit berkualitas, atau perlu sesi foto?
5. Apakah pembayaran online dibutuhkan sejak awal?
6. Siapa yang akan mengelola konten dan booking harian (jumlah admin)?
7. Perlu versi bahasa Inggris sejak MVP (untuk wisatawan asing)?
8. Anggaran dan target tanggal peluncuran?

---

## 15. Lampiran: Ringkasan Analisis Situs Referensi

**Yang layak dipertahankan**

- Opsi lepas kunci **dan** dengan sopir, dijelaskan berdampingan
- Layanan antar ke hotel, bandara, dan pelabuhan
- Layanan WhatsApp 24 jam sebagai kanal utama
- Bukti sosial: jumlah armada, rating Google, testimoni nyata
- Penjelasan syarat singkat (dokumen, area pakai, BBM, durasi, DP)
- FAQ dan artikel untuk SEO
- Layanan tambahan (wedding car, bandara, korporat)

**Yang perlu ditingkatkan**

- Alur booking terstruktur, bukan hanya tombol WhatsApp
- Filter dan perbandingan armada
- Informasi harga yang konsisten dan mudah dibandingkan
- Tampilan lebih ringkas, visual, dan cepat di ponsel
- Ketersediaan unit yang terlihat sebelum menghubungi admin
