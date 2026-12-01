# SELYNO Labs — Revised Product Roadmap

**Tanggal:** 28 November 2026  
**Tagline:** Make Work Flow.  
**Positioning:** Global Software Product Studio — Product Showcase & Lead Generation Platform  
**Baseline:** UI Template v1.9.3

## 1. Tujuan dan keputusan scope

Mempercepat peluncuran website untuk memperkenalkan produk software automation kepada pasar global. Pengunjung dapat mencoba demo tanpa registrasi. Jika tertarik membeli, pengunjung cukup mengisi email dan nomor WhatsApp. Inquiry disimpan di CMS dan notifikasi dikirim ke admin untuk tindak lanjut penjualan manual.

Ditunda: registrasi pelanggan, workspace onboarding, customer portal, subscription, checkout, payment gateway, invoice dan pembelian langsung. Prototype sebelumnya tetap disimpan untuk pengembangan jangka panjang.

## 2. Business flow

```mermaid
flowchart TD
 A[Visitor: Google / Social / Direct] --> B[Landing page dan katalog]
 B --> C[Product detail]
 C --> D[Try demo tanpa registrasi]
 C --> E[I'm Interested]
 D --> E
 E --> F[Input email dan WhatsApp + consent]
 F --> G[Validasi dan simpan lead]
 G --> H[Notifikasi email admin]
 H --> I[Follow-up melalui email / WhatsApp]
```

## 3. Public website

| Halaman | URL |
|---|---|
| Home | `/` |
| Products | `/products` |
| Product Detail | `/products/{slug}` |
| Product Demo | `/demo/{slug}` |
| About | `/about` |
| Blog & Insights | `/blog` |
| Blog Detail | `/blog/{slug}` |
| Contact | `/contact` |
| Privacy Policy | `/privacy-policy` |
| Terms of Service | `/terms` |

Rekomendasi URL lokal bahasa: `/en/products/monitor` dan `/id/products/monitor`. Website bilingual English/Indonesia, responsive, dengan branding premium minimalis, visual hero biru/violet, Plus Jakarta Sans, serta Dark/Light/System mode. CTA utama produk: Try Demo dan I'm Interested. Produk yang belum tersedia harus diberi status yang jelas.

## 4. CMS Administrator

Rekomendasi: Laravel + Filament untuk CMS; Blade + Livewire untuk website publik. Filament belum menjadi keputusan final.

| Modul | Fungsi |
|---|---|
| Dashboard | Statistik pengunjung, produk, demo dan leads |
| Products | CRUD produk |
| Categories | CRUD kategori |
| Product Leads | Kelola calon pembeli |
| Pages | Kelola halaman publik |
| Blog | Kelola artikel |
| Media Library | Upload gambar, logo, thumbnail |
| SEO Manager | Metadata, canonical, indexing, redirect |
| Navigation | Kelola menu |
| Homepage Settings | Hero, featured products, CTA |
| General Settings | Identitas, kontak, sosial media |
| Users & Roles | Administrator, editor, sales |
| Notification Settings | Email notifikasi admin |
| Activity Logs | Riwayat aktivitas admin |

## 5. Product Management

| Section | Field |
|---|---|
| General | Name, slug, category, icon |
| Content EN/ID | Title, short description, full description |
| Media | Thumbnail, banner, screenshots, video, alt text |
| Features & Benefits | Daftar fitur dan manfaat bilingual |
| Demo | Demo URL, enable/disable |
| Sales | Inquiry enable/disable, CTA label |
| FAQ | Pertanyaan dan jawaban bilingual |
| SEO EN/ID | Meta title, meta description, canonical override opsional |
| Social Sharing | Open Graph image |
| Publishing | Draft, Published, Archived |
| Configuration | Featured, sort order, availability |

Produk baru dapat ditambahkan melalui CMS tanpa mengubah source code halaman katalog/detail. Aplikasi demo tetap perlu dikembangkan atau disediakan secara terpisah.

Katalog prototype: Monitor, Flow, API, Hook, Media, Notify, Desk, Forms, Schedule, Reports, Docs, Sync. Semua masih konsep/prototype, bukan produk yang sudah diluncurkan.

## 6. Lead generation

Form calon pembeli: produk (otomatis dari halaman produk), email, nomor WhatsApp dengan kode negara, persetujuan untuk dihubungi. Tidak membutuhkan akun atau pembayaran.

Backend: validasi server-side, normalisasi nomor telepon, rate limiting dan proteksi spam, simpan inquiry, kirim email admin melalui queue. Jika email gagal, lead tetap tersimpan dan pengiriman dapat dicoba ulang. Notifikasi WhatsApp admin melalui WhatsApp Business API bersifat opsional. Data kontak tidak ditampilkan ke publik; akses dibatasi berdasarkan role. Sediakan privacy policy dan kebijakan retensi data.

Status lead: New, Contacted, Negotiation, Converted, Closed. CMS menyediakan filter, catatan follow-up, serta tombol membuka email dan WhatsApp calon pelanggan.

## 7. SEO & Analytics

- Server-side rendered HTML, URL ramah SEO, dynamic title dan description.
- Canonical URL, sitemap XML otomatis untuk konten publik yang diterbitkan, robots.txt, hreflang EN/ID.
- Open Graph dan metadata social sharing.
- Structured data SoftwareApplication dan BreadcrumbList sesuai konten nyata; jangan membuat harga atau rating fiktif.
- Image alt text, redirect 301, Core Web Vitals, optimasi gambar dan performa.
- Google Search Console, Google Analytics 4, blog dan content marketing.
- CMS dan demo yang tidak perlu terindeks menggunakan noindex sesuai kebutuhan; CMS tetap wajib dilindungi autentikasi.
- Meta keywords opsional, bukan faktor ranking Google.

## 8. Arsitektur teknologi

| Layer | Teknologi |
|---|---|
| Backend | Laravel modular monolith |
| Public frontend | Blade + Livewire |
| CMS | Filament (rekomendasi) |
| Styling | SELYNO Design System |
| Database | MySQL |
| Cache | Redis |
| Email | Laravel Mail / SMTP |
| Queue | Laravel Queue |
| Media | Local / S3-compatible |
| Deployment | Docker Compose + Nginx |
| Analytics | GA4 |
| Localization | Laravel Localization EN/ID |
| Spam protection | reCAPTCHA atau Turnstile + rate limiting |

Demo publik harus menggunakan data dummy atau lingkungan terisolasi, tidak mengakses data pelanggan atau kredensial produksi. Pisahkan repository, akun cloud, domain, dan data SELYNO dari lingkungan perusahaan tempat bekerja.

## 9. Revised roadmap

| Versi | Development | Status |
|---|---|---|
| v1.9.3 | Workspace Onboarding | Prototype tersedia; ditunda dari scope launch |
| v1.9.4 | CMS Administrator Mockup | Next |
| v1.9.5 | Product Management UI | Planned |
| v1.9.6 | Lead Management & Inquiry UI | Planned |
| v1.9.7 | SEO & Content Management UI | Planned |
| v1.9.8 | Public Website Finalization | Planned |
| v2.0 | Database & CMS Implementation | Planned |
| v2.1 | Dynamic Product Landing Pages | Planned |
| v2.2 | Lead Submission & Notification | Planned |
| v2.3 | SEO & Analytics Integration | Planned |
| v2.4 | Testing & Security Hardening | Planned |
| v3.0 | Production Launch | Planned |

## 10. Next action: v1.9.4

Buat CMS Administrator Mockup dengan sidebar, dashboard, statistik dummy, navigasi modul, tampilan login admin, serta desain konsisten dengan SELYNO. Tahap ini tetap frontend/mockup, belum database atau autentikasi nyata. Lanjutkan implementasi setelah review UI di local.

## 11. Catatan dan keputusan terbuka

- Domain selyno.com sebelumnya dilaporkan tersedia di Rumahweb; pembelian dan pemeriksaan merek belum dikonfirmasi.
- Filament, provider SMTP, provider proteksi spam, storage dan alamat email admin belum difinalisasi.
- Harga produk belum ditentukan; tidak ada checkout pada scope awal.
- Pengujian browser dan runtime Laravel prototype sebelumnya belum selesai.
- Dokumen ini merupakan revisi perencanaan, bukan bukti implementasi. Tidak ada perubahan source code pada tahap penyusunan roadmap ini.
