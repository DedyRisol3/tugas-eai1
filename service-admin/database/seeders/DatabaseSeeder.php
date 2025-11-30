<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
        ]);

        Setting::setValue('display_video_url', 'https://www.youtube.com/embed/2_VuNuTHGsg?autoplay=1&mute=1&controls=0&showinfo=0&rel=0&loop=1&playlist=2_VuNuTHGsg&modestbranding=1');
    }
}
