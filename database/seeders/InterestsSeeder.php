<?php

namespace Database\Seeders;

use App\Models\Interest;
use Illuminate\Database\Seeder;

class InterestsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->interests() as $key => $interest) {
            Interest::updateOrCreate([
                'name' => $interest,
            ]);
        }
    }

    private function interests()
    {
        return [
            'Arts & Crafts',
            'Cooking',
            'Cultural Diversity',
            'DIY',
            'Education & Learning',
            'Fitness',
            'Gardening',
            'Mindfulness',
            'Music',
            'Outdoor Activities',
            'Pets',
            'Photography',
            'Reading',
            'Self-care',
            'Social Justice',
            'Technology',
            'Travel',
            'Volunteering',
        ];
    }
}
