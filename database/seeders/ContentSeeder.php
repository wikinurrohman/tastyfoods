<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run()
    {
        $contents = [
            // Hero Section
            ['section' => 'hero', 'key' => 'heading', 'value' => 'TENTANG KAMI'],
            ['section' => 'hero', 'key' => 'image', 'value' => 'https://via.placeholder.com/1200x600?text=Hero+Image'],

            // Tentang Kami Section
            ['section' => 'tentang_kami', 'key' => 'heading', 'value' => 'APA SAJA MAKANAN KHAS NUSANTARA?'],
            ['section' => 'tentang_kami', 'key' => 'description', 'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur sem eget lacinia. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.'],
            ['section' => 'tentang_kami', 'key' => 'image', 'value' => 'https://via.placeholder.com/600x400?text=Tentang+Kami+Image'],

            // Visi & Misi Section
            ['section' => 'visi', 'key' => 'heading', 'value' => 'VISI'],
            ['section' => 'visi', 'key' => 'description', 'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna augue cursus tempus. Duis viverra metus et turpis elementum, elementum. Aliquam rutrum placerat tellus et sagittis. Curabitur facilisis lectus vitae eros malesuada eleifend. Mauris eget tellus odio. Phasellus ex at odio vulputate posuere. Morbi vel nunc tortor. Nunc nec tortor ullamcorper nec venenatis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer imperdiet erat vel leo rutrum lobortis.'],
            ['section' => 'misi', 'key' => 'heading', 'value' => 'MISI'],
            ['section' => 'misi', 'key' => 'description', 'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna augue cursus tempus. Duis viverra metus et turpis elementum, elementum. Aliquam rutrum placerat tellus et sagittis. Curabitur facilisis lectus vitae eros malesuada eleifend. Mauris eget tellus odio. Phasellus ex at odio vulputate posuere. Morbi vel nunc tortor. Nunc nec tortor ullamcorper nec venenatis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer imperdiet erat vel leo rutrum lobortis.'],

            // Berita Kami Section
            ['section' => 'berita_kami', 'key' => 'article_1_title', 'value' => 'Lorem Ipsum'],
            ['section' => 'berita_kami', 'key' => 'article_1_content', 'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur sem eget lacinia.'],
            ['section' => 'berita_kami', 'key' => 'article_1_image', 'value' => 'https://via.placeholder.com/300x200?text=Berita+1'],
            ['section' => 'berita_kami', 'key' => 'article_2_title', 'value' => 'Lorem Ipsum'],
            ['section' => 'berita_kami', 'key' => 'article_2_content', 'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur sem eget lacinia.'],
            ['section' => 'berita_kami', 'key' => 'article_2_image', 'value' => 'https://via.placeholder.com/300x200?text=Berita+2'],

            // Galeri Kami Section
            ['section' => 'galeri_kami', 'key' => 'image_1', 'value' => 'https://via.placeholder.com/300x300?text=Galeri+1'],
            ['section' => 'galeri_kami', 'key' => 'image_2', 'value' => 'https://via.placeholder.com/300x300?text=Galeri+2'],
            ['section' => 'galeri_kami', 'key' => 'image_3', 'value' => 'https://via.placeholder.com/300x300?text=Galeri+3'],
            ['section' => 'galeri_kami', 'key' => 'image_4', 'value' => 'https://via.placeholder.com/300x300?text=Galeri+4'],
            ['section' => 'galeri_kami', 'key' => 'image_5', 'value' => 'https://via.placeholder.com/300x300?text=Galeri+5'],
            ['section' => 'galeri_kami', 'key' => 'image_6', 'value' => 'https://via.placeholder.com/300x300?text=Galeri+6'],
            ['section' => 'galeri_kami', 'key' => 'image_7', 'value' => 'https://via.placeholder.com/300x300?text=Galeri+7'],
            ['section' => 'galeri_kami', 'key' => 'image_8', 'value' => 'https://via.placeholder.com/300x300?text=Galeri+8'],

            // Kontak Kami Section
            ['section' => 'kontak_kami', 'key' => 'email', 'value' => 'tastyfood@gmail.com'],
            ['section' => 'kontak_kami', 'key' => 'phone', 'value' => '+62 812 3456 7890'],
            ['section' => 'kontak_kami', 'key' => 'address', 'value' => 'Kota Bandung, Jawa Barat'],

            // Footer Section
            ['section' => 'footer', 'key' => 'description', 'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur sem eget lacinia. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.'],
        ];

        foreach ($contents as $content) {
            Content::create($content);
        }
    }
}