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
                'tagline' => 'A personal website with stories, projects, and a Spotify playlist.',
                'category' => 'personal-site',
                'description' => "Kiki's personal website introduces him and features his projects and a Spotify playlist.",
                'architecture_notes' => null,
                'key_features' => ['Project collection', 'Personal stories', 'Spotify playlist'],
                'tech_stack' => [],
                'github_url' => null,
                'demo_url' => 'https://mrizqys.web.id',
                'system_metrics' => null,
                'is_featured' => true,
                'sort_order' => 1,
            ],
        );

        Project::query()->updateOrCreate(
            ['slug' => 'travelguard'],
            [
                'title' => 'Travelguard',
                'tagline' => 'An accommodation and transport management app.',
                'category' => 'full-stack',
                'description' => 'Travelguard is an app for managing accommodation and transport.',
                'architecture_notes' => null,
                'key_features' => [],
                'tech_stack' => [],
                'github_url' => null,
                'demo_url' => 'https://mrizqys.web.id/Travel/travel/login.php',
                'system_metrics' => null,
                'is_featured' => true,
                'sort_order' => 2,
            ],
        );

        Project::query()->updateOrCreate(
            ['slug' => 'e-lib'],
            [
                'title' => 'E-Lib',
                'tagline' => 'An app for managing a library system.',
                'category' => 'full-stack',
                'description' => 'E-Lib is an app for managing a library system.',
                'architecture_notes' => null,
                'key_features' => [],
                'tech_stack' => [],
                'github_url' => null,
                'demo_url' => 'https://mrizqys.web.id/perpus/utama/login.php',
                'system_metrics' => null,
                'is_featured' => true,
                'sort_order' => 3,
            ],
        );
    }
}
