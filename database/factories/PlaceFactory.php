<?php

namespace Database\Factories;

use App\Models\Campus;
use App\Models\Place;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Place>
 */
class PlaceFactory extends Factory
{
    /**
     * Pemetaan nama tempat berdasarkan kategori agar selalu konsisten.
     */
    public const CATEGORY_NAMES = [
        'Cafet' => ['Kantin Utama', 'Kopi Kampus', 'Cafetaria Pusat', 'Warung Tekno', 'Kedai Mahasiswa'],
        'Lab' => ['Lab Komputer Terpadu', 'Lab Multimedia', 'Lab Riset Sains', 'Lab Bahasa', 'Lab Jaringan'],
        'Perpustakaan' => ['Perpustakaan Pusat', 'Ruang Baca Fakultas', 'Sudut Literasi', 'Perpustakaan Pascasarjana'],
        'Grha Samapta' => ['Grha Samapta Utama', 'Lobby Grha Samapta', 'Tribun Grha Samapta', 'Lapangan Grha Samapta'],
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campus_id' => Campus::factory(),
            'category' => fake()->randomElement(array_keys(self::CATEGORY_NAMES)),
            'name' => function (array $attributes): string {
                $category = $attributes['category'] ?? 'Cafet';
                $names = self::CATEGORY_NAMES[$category] ?? ['Area Kampus'];

                return Str::limit(fake()->randomElement($names) . ' ' . fake()->numerify('#'), 150, '');
            },
            'address' => Str::limit(fake()->streetAddress(), 255, ''),
        ];
    }
}
