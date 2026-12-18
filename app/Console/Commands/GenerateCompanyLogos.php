<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Company;
use Illuminate\Console\Command;

class GenerateCompanyLogos extends Command
{
    protected $signature = 'promart:logos';

    protected $description = 'Generate SVG logo icons for companies based on their category and name';

    private array $palette = [
        '#0d6efd', '#198754', '#dc3545', '#ffc107', '#6f42c1', '#20c997', '#fd7e14', '#0dcaf0', '#d63384', '#198038',
    ];

    public function handle(): int
    {
        $dir = public_path('images/logos');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $colorIndex = 0;
        $colorByCategory = [];

        $companies = Company::with('category')->get();

        foreach ($companies as $company) {
            $categoryId = $company->category_id;
            $categoryColor = $colorByCategory[$categoryId] ?? null;

            if (!$categoryColor) {
                $categoryColor = $this->palette[$colorIndex % count($this->palette)];
                $colorByCategory[$categoryId] = $categoryColor;
                $colorIndex++;
            }

            $initials = $this->getInitials($company->company_name);
            $icon = $company->category?->icon ?? 'box';
            $filename = $company->slug . '.svg';

            $svg = $this->buildSvg($categoryColor, $initials, $icon, $company->category?->name ?? 'Business');

            file_put_contents($dir . '/' . $filename, $svg);

            $company->update(['logo' => 'logos/' . $filename]);
            $this->line("Generated logo for {$company->company_name} ({$filename})");
        }

        $this->info('All company logos generated.');

        return self::SUCCESS;
    }

    private function getInitials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name));
        $initials = '';

        foreach ($words as $word) {
            if (!empty($word) && ctype_alpha($word[0])) {
                $initials .= strtoupper($word[0]);
            }
            if (strlen($initials) >= 2) {
                break;
            }
        }

        return $initials ?: 'PM';
    }

    private function buildSvg(string $color, string $initials, string $icon, string $name): string
    {
        $nameAbbr = ucwords($name);
        $escapedIcon = htmlspecialchars($icon, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$color}"/>
      <stop offset="100%" stop-color="{$color}" stop-opacity="0.72"/>
    </linearGradient>
  </defs>
  <rect width="120" height="120" rx="20" fill="url(#bg)"/>
  <circle cx="60" cy="60" r="44" fill="#ffffff" fill-opacity="0.14"/>
  <text x="60" y="72" font-family="Segoe UI, Arial, sans-serif" font-size="40" font-weight="bold" fill="#ffffff" text-anchor="middle" dominant-baseline="middle">{$initials}</text>
  <rect y="12" x="80" width="26" height="26" rx="6" fill="#ffffff"/>
  <text x="93" y="25" font-family="Segoe UI, Arial, sans-serif" font-size="16" fill="{$color}" text-anchor="middle" dominant-baseline="middle">{$escapedIcon}</text>
</svg>
SVG;
    }
}