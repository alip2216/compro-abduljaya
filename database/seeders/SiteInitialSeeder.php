<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SiteInitialSeeder extends Seeder
{
    /**
     * Mengisi data awal situs ABDUL JAYA Service Kelapa Gading secara idempoten.
     */
    public function run(): void
    {
        $settings = [
            'site_name' => 'ABDUL JAYA Service Kelapa Gading',
            'site_tagline' => 'Ahli Servis Mesin Pompa Air & Pengeboran Sumur Profesional',
            'business_area' => 'Kelapa Gading, Jakarta Utara & Sekitarnya',
            'address' => 'Jl. Boulevard Raya, Kelapa Gading, Jakarta Utara',
            'whatsapp_number' => '6281200000000',
            'whatsapp_display' => '0812-0000-0000 (Placeholder)',
            'phone_display' => '0812-0000-0000 (Placeholder)',
            'email_contact' => 'kontak@abduljayaservice.com',
            'operating_hours' => 'Senin - Minggu: 07.00 - 21.00 WIB (Siaga Darurat 24 Jam)',
            'hero_title' => 'Solusi Cepat Servis Pompa Air & Pengeboran Sumur Kelapa Gading',
            'hero_subtitle' => 'Teknisi berpengalaman untuk perbaikan segala merek pompa air, gulung dinamo, pemasangan toren, hingga pengeboran sumur bersih bergaransi.',
            'about_description' => 'ABDUL JAYA Service melayani jasa perbaikan mesin pompa air rumah tangga maupun komersial, instalasi pipa, perawatan toren, serta pengeboran sumur dangkal dan dalam di wilayah Kelapa Gading dan Jakarta Utara.',
            'meta_title' => 'ABDUL JAYA Service Kelapa Gading | Servis Pompa Air & Sumur Bor',
            'meta_description' => 'Jasa servis mesin pompa air panggilan, gulung dinamo, dan pengeboran sumur profesional di Kelapa Gading, Jakarta Utara. Bergaransi dan respons cepat.',
        ];

        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        $services = [
            [
                'slug' => 'servis-mesin-pompa-air',
                'title' => 'Servis Mesin Pompa Air',
                'short_description' => 'Perbaikan pompa air mati total, air tidak naik, suara kasar, bocor seal, hingga penggantian kapasitor dan otomatis.',
                'description' => 'Penanganan lengkap berbagai merek pompa air (Shimizu, Sanyo, Wasser, Grundfos, Panasonic) langsung di lokasi Anda dengan suku cadang berkualitas dan garansi pengerjaan.',
                'icon_class' => 'fas fa-tools',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'pengeboran-sumur-dangkal-dalam',
                'title' => 'Pengeboran Sumur Dangkal & Dalam',
                'short_description' => 'Jasa bor sumur standar maupun jet pump dan submersible untuk mendapatkan sumber air bersih, jernih, dan debit stabil.',
                'description' => 'Survei titik air, pengeboran sumur dengan peralatan lengkap, pemasangan pipa casing PVC standar SNI, serta instalasi pompa hingga air mengalir lancar.',
                'icon_class' => 'fas fa-water',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'gulung-dinamo-ganti-sparepart',
                'title' => 'Gulung Dinamo & Ganti Sparepart',
                'short_description' => 'Layanan gulung ulang lilitan tembaga dinamo pompa terbakar, ganti bearing, mechanical seal, dan impeller.',
                'description' => 'Perbaikan motor listrik pompa air menggunakan kawat tembaga murni tahan panas agar daya hisap kembali optimal dan awet digunakan jangka panjang.',
                'icon_class' => 'fas fa-cog',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'instalasi-toren-perbaikan-pipa',
                'title' => 'Instalasi Toren & Perbaikan Pipa',
                'short_description' => 'Pemasangan tandon/toren air, radar otomatis, pompa pendorong (booster), serta deteksi dan perbaikan pipa bocor.',
                'description' => 'Penataan jalur pipa air bersih rumah dan ruko di area Kelapa Gading agar tekanan air merata di setiap keran dan bebas kebocoran.',
                'icon_class' => 'fas fa-faucet',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }

        $faqs = [
            [
                'question' => 'Apakah ABDUL JAYA Service melayani panggilan ke rumah di Kelapa Gading?',
                'answer' => 'Ya, kami melayani servis panggilan langsung ke rumah, ruko, kantor, maupun gudang di seluruh area Kelapa Gading dan Jakarta Utara setiap hari.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'question' => 'Berapa estimasi biaya servis pompa air atau pengeboran sumur?',
                'answer' => 'Biaya disesuaikan dengan jenis kerusakan atau kedalaman pengeboran sumur. Teknisi akan melakukan pengecekan awal dan menginformasikan estimasi biaya transparan sebelum pengerjaan dimulai.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'question' => 'Apakah hasil perbaikan pompa air dan sumur bor mendapatkan garansi?',
                'answer' => 'Setiap pengerjaan servis maupun pengeboran sumur disertai garansi pengerjaan sesuai kesepakatan agar Anda merasa aman dan nyaman.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'question' => 'Berapa lama waktu pengerjaan servis mesin pompa air?',
                'answer' => 'Untuk kerusakan ringan hingga sedang seperti penggantian otomatis, kapasitor, seal, atau bearing umumnya dapat selesai di hari yang sama dalam 1–3 jam.',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::firstOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }
    }
}
