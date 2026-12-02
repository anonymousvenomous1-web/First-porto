<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::query()->updateOrCreate(
            ['slug' => 'paksadita-paksi'],
            [
                'title' => 'Paksadita Paksi',
                'tagline' => 'Situs pribadi berisi cerita, proyek, dan playlist.',
                'category' => 'personal-site',
                'description' => 'Situs pribadi Kiki yang memperkenalkan dirinya, menampilkan proyek, dan menyertakan playlist Spotify.',
                'architecture_notes' => null,
                'key_features' => ['Daftar proyek', 'Cerita pribadi', 'Playlist Spotify'],
                'tech_stack' => [],
                'github_url' => null,
                'demo_url' => 'https://mrizqys.web.id',
                'system_metrics' => null,
                'is_featured' => true,
                'sort_order' => 1,
            ],
        );
    }
}
