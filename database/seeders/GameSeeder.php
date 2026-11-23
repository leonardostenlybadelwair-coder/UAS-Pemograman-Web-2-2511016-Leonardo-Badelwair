<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'slug' => 'echoes-of-valoria',
                'title' => 'Echoes of Valoria',
                'category' => 'Petualangan',
                'year' => '2024',
                'rating' => 4.7,
                'platform' => 'PS5',
                'cover_image' => 'echoes.jpg',
                'cover_class' => 'cover-2',
                'desc' => 'Jelajahi reruntuhan kuno, teka-teki lingkungan, dan kisah penuh misteri.',
                'full_desc' => 'Susuri lembah luas, kuil bawah tanah, dan pulau misterius untuk mengungkap sejarah peradaban lama Valoria.',
            ],
            [
                'slug' => 'shadow-blade-zero',
                'title' => 'Shadow Blade Zero',
                'category' => 'Aksi',
                'year' => '2025',
                'rating' => 4.8,
                'platform' => 'PS5',
                'cover_image' => 'shadow.jpg',
                'cover_class' => 'cover-1',
                'desc' => 'Pertarungan pedang cepat dengan kombo presisi dan bos yang menantang.',
                'full_desc' => 'Hadapi gelombang lawan dan duel bos intens dengan sistem parry serta serangan balik cepat yang dioptimalkan untuk DualSense PS5.',
            ],
            [
                'slug' => 'uncharted-4-a-thiefs-end',
                'title' => "Uncharted 4: A Thief's End",
                'category' => 'Petualangan',
                'year' => '2016',
                'rating' => 4.9,
                'platform' => 'PS4',
                'cover_image' => 'Uncharted-4.jpg',
                'cover_class' => 'cover-2',
                'desc' => 'Petualangan sinematik Nathan Drake mencari harta karun bajak laut Henry Avery.',
                'full_desc' => 'Ikuti perjalanan penuh aksi, pemanjatan, teka-teki kuno, dan kisah keluarga Nathan Drake melintasi lokasi eksotis hingga pulau bajak laut Libertalia.',
            ],
            [
                'slug' => 'grand-theft-auto-v',
                'title' => 'Grand Theft Auto V',
                'category' => 'Aksi',
                'year' => '2013',
                'rating' => 4.9,
                'platform' => 'PS5',
                'cover_image' => 'gta5.jpg',
                'cover_class' => 'cover-3',
                'desc' => 'Aksi dunia terbuka penuh misi, kejar-kejaran seru, dan eksplorasi Los Santos.',
                'full_desc' => 'Ikuti kisah tiga karakter utama di kota Los Santos dan Blaine County dengan kebebasan menjelajah, misi kriminal, serta berbagai aktivitas seru.',
            ],
            [
                'slug' => 'tekken-8',
                'title' => 'Tekken 8',
                'category' => 'Aksi',
                'year' => '2024',
                'rating' => 4.7,
                'platform' => 'PS5',
                'cover_image' => 'tekken8.jpg',
                'cover_class' => 'cover-1',
                'desc' => 'Game pertarungan satu lawan satu dengan kombo bela diri dan karakter ikonik.',
                'full_desc' => 'Uji refleks dan strategi kombo di arena turnamen dengan beragam gaya bertarung, mode arcade, serta duel kompetitif.',
            ],
            [
                'slug' => 'ea-sports-fifa-22',
                'title' => 'EA Sports FIFA 22',
                'category' => 'Olahraga',
                'year' => '2021',
                'rating' => 4.5,
                'platform' => 'PS4',
                'cover_image' => 'fifa22.jpg',
                'cover_class' => 'cover-3',
                'desc' => 'Pertandingan sepak bola kompetitif dengan taktik tim, karier, dan laga seru.',
                'full_desc' => 'Susun strategi serangan dan pertahanan, atur pemain andalanmu, dan mainkan pertandingan sepak bola seru di berbagai mode.',
            ],
            [
                'slug' => 'ea-sports-f1-25',
                'title' => 'EA Sports F1 25',
                'category' => 'Balap',
                'year' => '2025',
                'rating' => 4.8,
                'platform' => 'PS5',
                'cover_image' => 'f125.jpg',
                'cover_class' => 'cover-3',
                'desc' => 'Balapan Formula 1 berkecepatan tinggi dengan strategi pit stop, cuaca dinamis, dan sirkuit resmi.',
                'full_desc' => 'Rasakan tensi kejuaraan Formula 1 di berbagai sirkuit dunia dengan pengaturan aerodinamika, manajemen ban, dan duel lap demi lap.',
            ],
            [
                'slug' => 'god-of-war-ragnarok',
                'title' => 'God of War Ragnarök',
                'category' => 'Petualangan',
                'year' => '2022',
                'rating' => 4.9,
                'platform' => 'PS5',
                'cover_image' => 'goodofwar.jpg',
                'cover_class' => 'cover-2',
                'desc' => 'Kratos dan Atreus menghadapi ancaman Ragnarök melintasi sembilan alam mitologi Nordik.',
                'full_desc' => 'Hadapi monster mitologi, pecahkan teka-teki kuno, dan ikuti ikatan ayah dan anak Kratos serta Atreus dalam petualangan epik.',
            ],
        ];

        $activeSlugs = array_column($games, 'slug');
        Game::whereNotIn('slug', $activeSlugs)->delete();

        foreach ($games as $game) {
            Game::updateOrCreate(
                ['slug' => $game['slug']],
                $game
            );
        }
    }
}