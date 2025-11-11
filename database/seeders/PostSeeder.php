<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('posts')->insert([
            // Interactive Multimedia
            [
                'title' => 'Human and Computer Interaction',
                'slug' => 'human-and-computer-interaction',
                'date' => '2024-06-02',
                'author' => 'Sabrina',
                'excerpt' => 'Human-Computer Interaction atau HCI adalah studi tentang bagaimana manusia berinteraksi...',
                'content' => 'Konten lengkap HCI, termasuk user testing dan prototyping.',
                'category' => 'Interactive Multimedia',
                'category_slug' => 'interactive-multimedia',
            ],
            [
                'title' => 'User Experience Fundamentals',
                'slug' => 'user-experience-fundamentals',
                'date' => '2024-06-04',
                'author' => 'Sabrina',
                'excerpt' => 'Dasar-dasar UX: research, personas, user flows.',
                'content' => 'Konten lengkap UX.',
                'category' => 'Interactive Multimedia',
                'category_slug' => 'interactive-multimedia',
            ],
            [
                'title' => 'Multimedia Design Principles',
                'slug' => 'multimedia-design-principles',
                'date' => '2024-06-07',
                'author' => 'Rina',
                'excerpt' => 'Prinsip desain multimedia untuk aplikasi interaktif.',
                'content' => 'Konten lengkap tentang desain multimedia.',
                'category' => 'Interactive Multimedia',
                'category_slug' => 'interactive-multimedia',
            ],
            [
                'title' => 'Animation in UI',
                'slug' => 'animation-in-ui',
                'date' => '2024-06-08',
                'author' => 'Rina',
                'excerpt' => 'Penggunaan animasi dalam antarmuka pengguna modern.',
                'content' => 'Konten lengkap animasi UI.',
                'category' => 'Interactive Multimedia',
                'category_slug' => 'interactive-multimedia',
            ],
            [
                'title' => 'Game Development Basics',
                'slug' => 'game-development-basics',
                'date' => '2024-06-09',
                'author' => 'Sabrina',
                'excerpt' => 'Dasar-dasar pengembangan game untuk multimedia.',
                'content' => 'Konten lengkap pengembangan game.',
                'category' => 'Interactive Multimedia',
                'category_slug' => 'interactive-multimedia',
            ],
            // Software Engineering
            [
                'title' => 'Software Architecture',
                'slug' => 'software-architecture',
                'date' => '2024-06-05',
                'author' => 'Andi',
                'excerpt' => 'Prinsip-prinsip arsitektur perangkat lunak dan pola desain.',
                'content' => 'Konten lengkap Software Architecture.',
                'category' => 'Software Engineering',
                'category_slug' => 'software-engineering',
            ],
            [
                'title' => 'Agile Development',
                'slug' => 'agile-development',
                'date' => '2024-06-06',
                'author' => 'Andi',
                'excerpt' => 'Agile adalah metode pengembangan perangkat lunak yang iteratif dan kolaboratif.',
                'content' => 'Konten lengkap Agile Development.',
                'category' => 'Software Engineering',
                'category_slug' => 'software-engineering',
            ],
            [
                'title' => 'Testing and QA',
                'slug' => 'testing-and-qa',
                'date' => '2024-06-10',
                'author' => 'Budi',
                'excerpt' => 'Dasar-dasar pengujian perangkat lunak dan quality assurance.',
                'content' => 'Konten lengkap testing dan QA.',
                'category' => 'Software Engineering',
                'category_slug' => 'software-engineering',
            ],
            [
                'title' => 'DevOps Introduction',
                'slug' => 'devops-introduction',
                'date' => '2024-06-11',
                'author' => 'Budi',
                'excerpt' => 'Pengenalan DevOps untuk pengembangan perangkat lunak modern.',
                'content' => 'Konten lengkap DevOps.',
                'category' => 'Software Engineering',
                'category_slug' => 'software-engineering',
            ],
            [
                'title' => 'Requirements Engineering',
                'slug' => 'requirements-engineering',
                'date' => '2024-06-12',
                'author' => 'Andi',
                'excerpt' => 'Teknik dan proses rekayasa kebutuhan perangkat lunak.',
                'content' => 'Konten lengkap requirements engineering.',
                'category' => 'Software Engineering',
                'category_slug' => 'software-engineering',
            ],
        ]);
    }
}
