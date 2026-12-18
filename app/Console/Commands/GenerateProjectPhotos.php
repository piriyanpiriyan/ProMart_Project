<?php

namespace App\Console\Commands;

use App\Models\Project;
use Illuminate\Console\Command;

class GenerateProjectPhotos extends Command
{
    protected $signature = 'promart:project-photos';

    protected $description = 'Generate sample placeholder gallery images for projects';

    private array $gradients = [
        ['#0d6efd', '#0a1f44'],
        ['#198754', '#064e3b'],
        ['#dc3545', '#7f1d1d'],
        ['#ffc107', '#92400e'],
        ['#6f42c1', '#4c1d95'],
        ['#20c997', '#134e4a'],
    ];

    public function handle(): int
    {
        $projects = Project::all();
        $colorIndex = 0;
        $count = 0;

        foreach ($projects as $project) {
            $dir = storage_path('app/public/project-photos/' . $project->id);
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $color = $this->gradients[$colorIndex % count($this->gradients)];
            $colorIndex++;

            // Generate 2 sample images per project
            for ($i = 1; $i <= 2; $i++) {
                $file = $dir . '/' . $i . '.svg';
                file_put_contents($file, $this->buildImage($color[0], $color[1], $project->title, $i));

                $relative = 'project-photos/' . $project->id . '/' . $i . '.svg';
                $exists = $project->photos()->where('path', $relative)->exists();

                if (!$exists) {
                    $project->photos()->create(['path' => $relative]);
                    $count++;
                }
            }

            $this->line("Added photos for {$project->title}");
        }

        $this->info("Generated {$count} new project photos.");

        return self::SUCCESS;
    }

    private function buildImage(string $start, string $end, string $title, int $index): string
    {
        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$start}"/>
      <stop offset="100%" stop-color="{$end}"/>
    </linearGradient>
  </defs>
  <rect width="800" height="500" fill="url(#bg)"/>
  <g transform="translate(400 230)" fill="#ffffff" fill-opacity="0.15">
    <rect x="-120" y="-90" width="70" height="180" rx="4"/>
    <rect x="-40" y="-130" width="70" height="220" rx="4"/>
    <rect x="40" y="-60" width="70" height="150" rx="4"/>
    <rect x="120" y="-100" width="70" height="190" rx="4"/>
  </g>
  <text x="400" y="400" font-family="Segoe UI, Arial, sans-serif" font-size="30" font-weight="bold" fill="#ffffff" text-anchor="middle">{$safeTitle}</text>
  <text x="400" y="440" font-family="Segoe UI, Arial, sans-serif" font-size="18" fill="#ffffff" fill-opacity="0.8" text-anchor="middle">Sample project photo {$index}</text>
</svg>
SVG;
    }
}