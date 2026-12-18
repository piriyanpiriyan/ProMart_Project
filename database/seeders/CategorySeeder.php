<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'General Contracting', 'slug' => 'general-contracting', 'icon' => 'building', 'description' => 'Full-service construction and project contracting.'],
            ['name' => 'Architecture & Design', 'slug' => 'architecture-design', 'icon' => 'rulers', 'description' => 'Architectural planning, drafting and design services.'],
            ['name' => 'Civil Engineering', 'slug' => 'civil-engineering', 'icon' => 'diagram', 'description' => 'Structural and civil engineering services.'],
            ['name' => 'Electrical Services', 'slug' => 'electrical-services', 'icon' => 'lightning', 'description' => 'Electrical installation, wiring and maintenance.'],
            ['name' => 'Plumbing & Sanitation', 'slug' => 'plumbing-sanitation', 'icon' => 'droplet', 'description' => 'Plumbing, drainage and sanitation works.'],
            ['name' => 'Interior & Finishing', 'slug' => 'interior-finishing', 'icon' => 'palette', 'description' => 'Interior design, painting and finishing works.'],
            ['name' => 'Building Materials & Suppliers', 'slug' => 'building-materials', 'icon' => 'truck', 'description' => 'Suppliers of construction materials and equipment.'],
            ['name' => 'Landscaping & Excavation', 'slug' => 'landscaping-excavation', 'icon' => 'tree', 'description' => 'Land clearing, excavation and landscaping services.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}