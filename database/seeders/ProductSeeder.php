<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Data diambil dari referensi D:\politan\app.js (PRODUCTS_DATA).
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Beras Organik Pandan Wangi 5kg',
                'category' => 'Pangan & Beras',
                'price' => 78000,
                'stock' => 42,
                'description' => 'Beras aromatik varietas Pandan Wangi yang dibudidayakan tanpa pestisida sintetis di lahan praktik mahasiswa dengan sistem irigasi tetes terpadu.',
                'image' => 'assets/images/produk-beras-organik.png',
            ],
            [
                'name' => 'Kopi Robusta Politan 250g',
                'category' => 'Perkebunan',
                'price' => 45000,
                'stock' => 28,
                'description' => 'Biji kopi robusta petik merah dari kebun percobaan dataran tinggi, disangrai medium oleh unit pengolahan hasil perkebunan untuk aroma cokelat dan karamel seimbang.',
                'image' => 'assets/images/produk-kopi-robusta.png',
            ],
            [
                'name' => 'Pupuk Kompos Organik 10kg',
                'category' => 'Pupuk & Sarana',
                'price' => 32000,
                'stock' => 65,
                'description' => 'Kompos matang kaya mikroba menguntungkan dari pengolahan limbah biomassa kampus untuk memperbaiki struktur tanah dan menyuburkan tanaman hortikultura.',
                'image' => 'assets/images/produk-pupuk-kompos.png',
            ],
            [
                'name' => 'Madu Hutan Lestari 350ml',
                'category' => 'Hasil Hutan',
                'price' => 95000,
                'stock' => 0,
                'description' => 'Madu murni hasil budidaya lebah hutan binaan Program Studi Agribisnis tanpa pemanis tambahan, sedang menunggu jadwal panen periode berikutnya.',
                'image' => 'assets/images/produk-madu-hutan.png',
            ],
            [
                'name' => 'Paket Sayuran Hidroponik Segar',
                'category' => 'Hortikultura',
                'price' => 28000,
                'stock' => 18,
                'description' => 'Sayuran daun bebas residu pestisida yang dipanen pagi hari langsung dari greenhouse hidroponik tenaga surya Politeknik Pertanian.',
                'image' => 'assets/images/berita-greenhouse.png',
            ],
            [
                'name' => 'Benih Padi Pandan Wangi 2kg',
                'category' => 'Pangan & Beras',
                'price' => 52000,
                'stock' => 34,
                'description' => 'Benih padi unggul hasil seleksi lahan praktik terpadu dengan daya tumbuh tinggi, cocok untuk budidaya padi organik ramah lingkungan.',
                'image' => 'assets/images/berita-panen.png',
            ],
            [
                'name' => 'Kopi Robusta Bubuk Halus 500g',
                'category' => 'Perkebunan',
                'price' => 82000,
                'stock' => 15,
                'description' => 'Versi giling halus dari kopi robusta petik merah kampus, siap seduh tubruk maupun espresso rumahan untuk kebutuhan kantor dan UMKM kedai kopi.',
                'image' => 'assets/images/produk-kopi-robusta.png',
            ],
            [
                'name' => 'Pupuk Kompos Media Semai 5kg',
                'category' => 'Pupuk & Sarana',
                'price' => 20000,
                'stock' => 0,
                'description' => 'Campuran kompos halus dan sekam bakar steril khusus untuk penyemaian benih sayuran dan tanaman hias di polybag atau tray semai.',
                'image' => 'assets/images/produk-pupuk-kompos.png',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}
