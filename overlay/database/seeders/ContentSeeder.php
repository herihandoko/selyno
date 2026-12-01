<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = $this->seedCategories();
        $tags = $this->seedTags();
        $authorId = User::query()->where('is_admin', true)->value('id');

        foreach ($this->articles() as $article) {
            $tagSlugs = $article['tags'];
            unset($article['tags']);
            $article['blog_category_id'] = $categories[$article['blog_category_id']]->id;
            $article['author_id'] = $authorId;

            $record = Article::query()->updateOrCreate(['slug' => $article['slug']], $article);
            $record->tags()->sync(collect($tagSlugs)->map(fn (string $slug) => $tags[$slug]->id)->all());
        }

        foreach ($this->pages() as $page) {
            Page::query()->updateOrCreate(['slug' => $page['slug']], $page);
        }
    }

    private function seedCategories(): array
    {
        $rows = [
            ['slug' => 'product-updates', 'name_en' => 'Product Updates', 'name_id' => 'Pembaruan Produk'],
            ['slug' => 'engineering', 'name_en' => 'Engineering', 'name_id' => 'Rekayasa'],
            ['slug' => 'company-news', 'name_en' => 'Company News', 'name_id' => 'Berita Perusahaan'],
            ['slug' => 'guides', 'name_en' => 'Guides', 'name_id' => 'Panduan'],
        ];

        $categories = [];
        foreach ($rows as $row) {
            $categories[$row['slug']] = BlogCategory::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }

        return $categories;
    }

    private function seedTags(): array
    {
        $rows = [
            ['slug' => 'laravel', 'name_en' => 'Laravel', 'name_id' => 'Laravel'],
            ['slug' => 'security', 'name_en' => 'Security', 'name_id' => 'Keamanan'],
            ['slug' => 'analytics', 'name_en' => 'Analytics', 'name_id' => 'Analitik'],
            ['slug' => 'release', 'name_en' => 'Release', 'name_id' => 'Rilis'],
            ['slug' => 'tutorial', 'name_en' => 'Tutorial', 'name_id' => 'Tutorial'],
            ['slug' => 'cms', 'name_en' => 'CMS', 'name_id' => 'CMS'],
        ];

        $tags = [];
        foreach ($rows as $row) {
            $tags[$row['slug']] = BlogTag::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }

        return $tags;
    }

    private function articles(): array
    {
        return [
            [
                'slug' => 'introducing-the-content-workspace',
                'title_en' => 'Introducing the content workspace',
                'title_id' => 'Memperkenalkan ruang kerja konten',
                'excerpt_en' => 'A first look at how editors publish bilingual pages and articles from one admin.',
                'excerpt_id' => 'Cuplikan awal cara editor menerbitkan halaman dan artikel dwibahasa dari satu admin.',
                'body_en' => '<p>The content workspace keeps English and Indonesian copy side by side. Editors can draft, schedule, and publish without leaving the admin.</p><p>This sample article is dummy data for local review.</p>',
                'body_id' => '<p>Ruang kerja konten menempatkan naskah Inggris dan Indonesia berdampingan. Editor dapat membuat draf, menjadwalkan, dan menerbitkan tanpa keluar dari admin.</p><p>Artikel contoh ini adalah data dummy untuk peninjauan lokal.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(12),
                'blog_category_id' => 'product-updates',
                'tags' => ['cms', 'release'],
                'seo_title_en' => 'Introducing the content workspace',
                'seo_title_id' => 'Memperkenalkan ruang kerja konten',
                'seo_description_en' => 'How the bilingual content workspace helps editors publish pages and articles.',
                'seo_description_id' => 'Cara ruang kerja konten dwibahasa membantu editor menerbitkan halaman dan artikel.',
            ],
            [
                'slug' => 'shipping-smaller-releases',
                'title_en' => 'Shipping smaller releases',
                'title_id' => 'Merilis pembaruan yang lebih kecil',
                'excerpt_en' => 'Why the team prefers short release notes over large launch announcements.',
                'excerpt_id' => 'Alasan tim memilih catatan rilis singkat dibanding pengumuman peluncuran besar.',
                'body_en' => '<p>Smaller releases make it easier to see what changed and to roll back a single fix. Each note lists the user-facing change and the date it became available.</p>',
                'body_id' => '<p>Rilis yang lebih kecil memudahkan melihat apa yang berubah dan mengembalikan satu perbaikan. Setiap catatan memuat perubahan yang terlihat pengguna dan tanggal perilisannya.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(8),
                'blog_category_id' => 'product-updates',
                'tags' => ['release'],
                'seo_title_en' => 'Shipping smaller releases',
                'seo_title_id' => 'Merilis pembaruan yang lebih kecil',
                'seo_description_en' => 'A short note on why smaller product releases are easier to review.',
                'seo_description_id' => 'Catatan singkat tentang mengapa rilis produk yang lebih kecil lebih mudah ditinjau.',
            ],
            [
                'slug' => 'how-admin-access-is-separated',
                'title_en' => 'How admin access is separated',
                'title_id' => 'Bagaimana akses admin dipisahkan',
                'excerpt_en' => 'Editors manage content, sales follow leads, and only super-admins provision staff.',
                'excerpt_id' => 'Editor mengelola konten, sales menindaklanjuti prospek, dan hanya super-admin yang membuat akun staf.',
                'body_en' => '<p>Staff accounts stay on the default web guard. Content permissions and lead permissions are separate, so a sales account cannot edit published pages.</p>',
                'body_id' => '<p>Akun staf memakai web guard bawaan. Izin konten dan izin prospek dipisah, sehingga akun sales tidak dapat mengubah halaman yang sudah terbit.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'blog_category_id' => 'engineering',
                'tags' => ['security', 'laravel'],
                'seo_title_en' => 'How admin access is separated',
                'seo_title_id' => 'Bagaimana akses admin dipisahkan',
                'seo_description_en' => 'A plain-language overview of staff roles in the admin.',
                'seo_description_id' => 'Ringkasan sederhana peran staf di admin.',
            ],
            [
                'slug' => 'writing-a-bilingual-article',
                'title_en' => 'Writing a bilingual article',
                'title_id' => 'Menulis artikel dwibahasa',
                'excerpt_en' => 'A short checklist for title, excerpt, body, and SEO fields in both languages.',
                'excerpt_id' => 'Daftar periksa singkat untuk judul, ringkasan, isi, dan bidang SEO dalam dua bahasa.',
                'body_en' => '<p>Start with the English title, then write the Indonesian title to the same length. Fill both excerpts before the body so the blog card has a summary even if the article is still in review.</p>',
                'body_id' => '<p>Mulai dari judul Inggris, lalu tulis judul Indonesia dengan panjang yang setara. Isi kedua ringkasan sebelum isi artikel agar kartu blog tetap punya cuplikan meski artikel masih ditinjau.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(3),
                'blog_category_id' => 'guides',
                'tags' => ['tutorial', 'cms'],
                'seo_title_en' => 'Writing a bilingual article',
                'seo_title_id' => 'Menulis artikel dwibahasa',
                'seo_description_en' => 'Checklist for bilingual article fields in the admin.',
                'seo_description_id' => 'Daftar periksa bidang artikel dwibahasa di admin.',
            ],
            [
                'slug' => 'reading-inquiry-trends',
                'title_en' => 'Reading inquiry trends',
                'title_id' => 'Membaca tren inquiry',
                'excerpt_en' => 'Draft notes on which product pages attract the most inquiries.',
                'excerpt_id' => 'Catatan draf tentang halaman produk yang paling banyak menerima inquiry.',
                'body_en' => '<p>This draft compares inquiry volume by product. It is not published, so it stays off the public blog.</p>',
                'body_id' => '<p>Draf ini membandingkan jumlah inquiry per produk. Artikel ini belum terbit, jadi tidak muncul di blog publik.</p>',
                'status' => 'draft',
                'published_at' => null,
                'blog_category_id' => 'guides',
                'tags' => ['analytics'],
                'seo_title_en' => 'Reading inquiry trends',
                'seo_title_id' => 'Membaca tren inquiry',
                'seo_description_en' => 'Draft notes on inquiry trends.',
                'seo_description_id' => 'Catatan draf tentang tren inquiry.',
            ],
            [
                'slug' => 'studio-visit-recap',
                'title_en' => 'Studio visit recap',
                'title_id' => 'Ringkasan kunjungan studio',
                'excerpt_en' => 'An archived recap from an internal studio visit.',
                'excerpt_id' => 'Ringkasan yang diarsipkan dari kunjungan studio internal.',
                'body_en' => '<p>The visit covered the publishing workflow and the questions editors ask most often. This recap is archived and is not on the public blog.</p>',
                'body_id' => '<p>Kunjungan itu membahas alur penerbitan dan pertanyaan yang paling sering diajukan editor. Ringkasan ini diarsipkan dan tidak ada di blog publik.</p>',
                'status' => 'archived',
                'published_at' => now()->subMonths(2),
                'blog_category_id' => 'company-news',
                'tags' => ['cms'],
                'seo_title_en' => 'Studio visit recap',
                'seo_title_id' => 'Ringkasan kunjungan studio',
                'seo_description_en' => 'Archived recap of an internal studio visit.',
                'seo_description_id' => 'Ringkasan terarsip dari kunjungan studio internal.',
            ],
            [
                'slug' => 'preview-of-the-next-catalog',
                'title_en' => 'Preview of the next catalog',
                'title_id' => 'Pratinjau katalog berikutnya',
                'excerpt_en' => 'Scheduled for a future date, so the public blog hides it until then.',
                'excerpt_id' => 'Dijadwalkan untuk tanggal mendatang, jadi blog publik menyembunyikannya sampai waktu itu.',
                'body_en' => '<p>This preview is marked published but dated in the future. The admin list shows it, while the public blog waits until the publication date.</p>',
                'body_id' => '<p>Pratinjau ini berstatus terbit tetapi bertanggal di masa depan. Daftar admin menampilkannya, sementara blog publik menunggu sampai tanggal terbit.</p>',
                'status' => 'published',
                'published_at' => now()->addDays(14),
                'blog_category_id' => 'product-updates',
                'tags' => ['release', 'cms'],
                'seo_title_en' => 'Preview of the next catalog',
                'seo_title_id' => 'Pratinjau katalog berikutnya',
                'seo_description_en' => 'A scheduled catalog preview that is not public yet.',
                'seo_description_id' => 'Pratinjau katalog terjadwal yang belum publik.',
            ],
        ];
    }

    private function pages(): array
    {
        return [
            [
                'slug' => 'privacy-policy',
                'title_en' => 'Privacy Policy',
                'title_id' => 'Kebijakan Privasi',
                'body_en' => '<p>This dummy privacy policy explains that inquiry forms store the name, email, and message a visitor submits. Replace this copy before launch.</p>',
                'body_id' => '<p>Kebijakan privasi dummy ini menjelaskan bahwa formulir inquiry menyimpan nama, email, dan pesan yang dikirim pengunjung. Ganti naskah ini sebelum peluncuran.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(20),
                'seo_title_en' => 'Privacy Policy',
                'seo_title_id' => 'Kebijakan Privasi',
                'seo_description_en' => 'Sample privacy policy for local review.',
                'seo_description_id' => 'Contoh kebijakan privasi untuk peninjauan lokal.',
            ],
            [
                'slug' => 'terms',
                'title_en' => 'Terms of Use',
                'title_id' => 'Ketentuan Penggunaan',
                'body_en' => '<p>These dummy terms describe acceptable use of the public site and product inquiry form. Have them reviewed before publication to customers.</p>',
                'body_id' => '<p>Ketentuan dummy ini menjelaskan penggunaan yang wajar atas situs publik dan formulir inquiry produk. Tinjau naskah ini sebelum dipublikasikan ke pelanggan.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(20),
                'seo_title_en' => 'Terms of Use',
                'seo_title_id' => 'Ketentuan Penggunaan',
                'seo_description_en' => 'Sample terms of use for local review.',
                'seo_description_id' => 'Contoh ketentuan penggunaan untuk peninjauan lokal.',
            ],
            [
                'slug' => 'careers',
                'title_en' => 'Careers',
                'title_id' => 'Karier',
                'body_en' => '<p>We are drafting open roles for design, engineering, and customer success. This page is still a draft.</p>',
                'body_id' => '<p>Kami sedang menyusun lowongan untuk desain, rekayasa, dan customer success. Halaman ini masih berupa draf.</p>',
                'status' => 'draft',
                'published_at' => null,
                'seo_title_en' => 'Careers',
                'seo_title_id' => 'Karier',
                'seo_description_en' => 'Draft careers page.',
                'seo_description_id' => 'Draf halaman karier.',
            ],
            [
                'slug' => 'faq',
                'title_en' => 'Frequently asked questions',
                'title_id' => 'Pertanyaan yang sering diajukan',
                'body_en' => '<p><strong>Can I request a demo?</strong> Yes. Open a product page and send an inquiry.</p><p><strong>Which languages are supported?</strong> The public site serves English and Indonesian.</p>',
                'body_id' => '<p><strong>Apakah saya bisa meminta demo?</strong> Ya. Buka halaman produk dan kirim inquiry.</p><p><strong>Bahasa apa yang didukung?</strong> Situs publik tersedia dalam bahasa Inggris dan Indonesia.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(6),
                'seo_title_en' => 'Frequently asked questions',
                'seo_title_id' => 'Pertanyaan yang sering diajukan',
                'seo_description_en' => 'Sample answers about demos and languages.',
                'seo_description_id' => 'Contoh jawaban tentang demo dan bahasa.',
            ],
            [
                'slug' => 'press',
                'title_en' => 'Press',
                'title_id' => 'Pers',
                'body_en' => '<p>Archived press boilerplate from an earlier draft. It is kept in the admin for reference.</p>',
                'body_id' => '<p>Naskah pers yang diarsipkan dari draf sebelumnya. Naskah ini disimpan di admin sebagai referensi.</p>',
                'status' => 'archived',
                'published_at' => now()->subMonths(3),
                'seo_title_en' => 'Press',
                'seo_title_id' => 'Pers',
                'seo_description_en' => 'Archived press boilerplate.',
                'seo_description_id' => 'Naskah pers yang diarsipkan.',
            ],
        ];
    }
}
