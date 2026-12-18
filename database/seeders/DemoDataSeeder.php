<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\Listing;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@promart.lk'],
            [
                'name' => 'Platform Administrator',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@promart.lk'],
            [
                'name' => 'Demo Customer',
                'password' => 'password',
                'role' => 'customer',
                'phone' => '077-000-0000',
            ]
        );

        $this->createCompany(
            'LankaBuild Contractors',
            'general-contracting',
            'Full-service construction contractor based in Colombo handling residential and commercial projects with 15+ years of experience.',
            'Colombo',
            '077-123-4567',
            'lankabuild.lk',
            'CBC-2021-0041',
            true,
            [
                ['House Construction', 'Complete house construction from foundation to finishing.', 18500000, 'per_project', 'Colombo'],
                ['Office Renovation', 'Commercial office space renovation and fit-out.', 2500000, 'per_project', 'Colombo'],
                ['Site Supervision', 'Professional construction site supervision by qualified engineers.', 3500, 'per_hour', 'Colombo'],
            ],
            [
                ['Completed Villa in Mount Lavinia', '3-storey luxury villa with swimming pool completed in 14 months.', 'Mount Lavinia', now()->subMonths(6)],
                ['Retail Building in Kandy', '3-floor retail complex with modern facade.', 'Kandy', now()->subMonths(14)],
            ]
        );

        $this->createCompany(
            'Metro Engineering Solutions',
            'civil-engineering',
            'Civil and structural engineering consultancy offering design, analysis, and site engineering services for infrastructure projects.',
            'Colombo',
            '077-234-5678',
            'metroeng.lk',
            'CENG-2022-0117',
            true,
            [
                ['Structural Design', 'Structural design and analysis for buildings and bridges.', null, 'negotiable', 'Colombo'],
                ['Foundation Works', 'Piling, footing and foundation construction services.', 450000, 'per_project', 'Colombo'],
                ['Project Engineering', 'On-site project engineering and quality control.', 2800, 'per_hour', 'Anywhere in Sri Lanka'],
            ],
            [
                ['Highway Bridge Analysis', 'Structural analysis for 120m span highway bridge.', 'Galle', now()->subMonths(9)],
            ]
        );

        $this->createCompany(
            'Ceylon Electrical Works',
            'electrical-services',
            'Licensed electrical contractor specializing in domestic, commercial, and industrial electrical installations and maintenance.',
            'Negombo',
            '077-345-6789',
            null,
            'CEW-2020-0022',
            true,
            [
                ['Domestic Wiring', 'Complete electrical wiring for houses and apartments.', 150000, 'per_project', 'Negombo'],
                ['Panel Installation', 'Distribution board and panel installation.', 75000, 'per_project', 'Negombo'],
                ['Emergency Repairs', '24/7 emergency electrical fault finding and repairs.', 2000, 'per_hour', 'Negombo'],
            ],
            [
                ['Factory Electrical Upgrade', 'Complete re-wiring of garment factory with 400A supply upgrade.', 'Katunayake', now()->subMonths(4)],
            ]
        );

        $this->createCompany(
            'AquaFlow Plumbing Co.',
            'plumbing-sanitation',
            'Professional plumbing and sanitation services for residential and commercial projects, including drainage design and installation.',
            'Gampaha',
            '077-456-7890',
            'aquaflow.lk',
            'APC-2023-0064',
            true,
            [
                ['Bathroom Installation', 'Complete bathroom plumbing installation.', 95000, 'per_project', 'Gampaha'],
                ['Water Tank Installation', 'Overhead and underground water tank installation.', 120000, 'per_project', 'Gampaha'],
                ['Leak Repair Service', 'Pipe leak detection and repair services.', 1500, 'per_hour', 'Gampaha'],
            ],
            [
                ['Apartment Plumbing System', 'Full plumbing for 20-unit apartment block.', 'Gampaha', now()->subMonths(7)],
            ]
        );

        $this->createCompany(
            'DilBuild Materials',
            'building-materials',
            'Trusted supplier of cement, steel, sand, bricks, and roofing materials with island-wide delivery.',
            'Kandy',
            '077-567-8901',
            'dilbuild.lk',
            'DBS-2019-0033',
            true,
            [
                ['Cement Supply', 'Cement bags delivered island-wide at wholesale rates.', 3800, 'fixed', 'Kandy'],
                ['Steel Reinforcement', 'TMT steel bars in all standard sizes.', null, 'negotiable', 'Kandy'],
                ['Roofing Materials', 'Roofing sheets, tiles and accessories.', null, 'negotiable', 'Kandy'],
            ],
            [
                ['Materials for Hospital Wing', 'Supplied steel and cement for new hospital wing.', 'Peradeniya', now()->subMonths(3)],
            ]
        );

        $this->createCompany(
            'Elegant Interiors',
            'interior-finishing',
            'Interior design and finishing specialists offering painting, false ceiling, tiling, and custom joinery.',
            'Kurunegala',
            '077-678-9012',
            'elegantinteriors.lk',
            'EIN-2024-0088',
            false,
            [
                ['Full Interior Fit-Out', 'Complete interior design and fit-out service.', 1500000, 'per_project', 'Kurunegala'],
                ['Painting Services', 'Interior and exterior painting with premium finishes.', 350, 'per_square_feet', 'Kurunegala'],
                ['False Ceiling', 'Gypsum false ceiling design and installation.', 900, 'per_square_feet', 'Kurunegala'],
            ],
            [
                ['Modern Apartment Interior', 'Interior design for modern 3-bedroom apartment.', 'Kurunegala', now()->subMonths(2)],
            ]
        );

        $this->createCompany(
            'GreenScape Landscaping',
            'landscaping-excavation',
            'Land clearing, excavation, grading, and professional landscaping services for housing and commercial projects.',
            'Colombo',
            '077-789-0123',
            'greenscape.lk',
            'GSL-2022-0199',
            true,
            [
                ['Site Clearing', 'Land clearing and preparation services.', 85000, 'per_project', 'Colombo'],
                ['Landscaping Design', 'Garden and compound landscaping design.', 250000, 'per_project', 'Colombo'],
                ['Excavation Works', 'Excavation and earth-moving with modern machinery.', 7000, 'per_hour', 'Colombo'],
            ],
            [
                ['Garden for Villa Project', 'Designed tropical garden for luxury villa.', 'Battaramulla', now()->subMonths(5)],
            ]
        );

        $this->createCompany(
            'NorthPoint Architecture',
            'architecture-design',
            'Architectural design studio providing planning, drafting, and approval assistance for residential and commercial projects.',
            'Jaffna',
            '077-890-1234',
            'northpoint.lk',
            'NPA-2023-0055',
            false,
            [
                ['Architectural Plans', 'Complete architectural plans with council approval assistance.', 400000, 'per_project', 'Jaffna'],
                ['3D Visualization', 'Photorealistic 3D renders and walkthroughs.', 75000, 'per_project', 'Jaffna'],
                ['Renovation Design', 'Design for house extensions and renovations.', 250000, 'per_project', 'Jaffna'],
            ],
            [
                ['Twin House Design', 'Twin house architectural design in Jaffna.', 'Jaffna', now()->subMonths(8)],
            ]
        );

        $this->createCompany(
            'Jaffna Civil Works',
            'civil-engineering',
            'Jaffna-based civil engineering company offering road construction, retaining walls, and land development for residential and municipal projects.',
            'Jaffna',
            '077-912-3456',
            'jaffnacivil.lk',
            'JCW-2020-0071',
            true,
            [
                ['Road Construction', 'Private access roads and driveway construction.', 850000, 'per_project', 'Jaffna'],
                ['Retaining Walls', 'Design and construction of retaining walls.', 45000, 'per_project', 'Jaffna'],
                ['Land Development', 'Plot leveling and land preparation services.', 60000, 'per_project', 'Jaffna'],
            ],
            [
                ['Street Renovation Project', 'Renovation of 2km village road with drainage.', 'Jaffna', now()->subMonths(6)],
            ]
        );

        $this->createCompany(
            'Northern Electricals',
            'electrical-services',
            'Licensed electrical contractor serving Jaffna and the Northern Province with domestic, commercial, and solar installation services.',
            'Jaffna',
            '077-823-4567',
            'northernelectricals.lk',
            'NEL-2019-0012',
            true,
            [
                ['Solar Installation', 'Residential and commercial solar power system installation.', 350000, 'per_project', 'Jaffna'],
                ['House Wiring', 'Complete house wiring and rewiring services.', 140000, 'per_project', 'Jaffna'],
                ['Generator Setup', 'Generator installation and backup power systems.', 180000, 'per_project', 'Jaffna'],
            ],
            [
                ['Solar for Community Hall', 'Installed 5kW solar system for a community hall.', 'Nallur', now()->subMonths(4)],
            ]
        );

        $this->createCompany(
            'Nallur Building Materials',
            'building-materials',
            'Trusted supplier of cement, steel, sand and bricks in Jaffna with free delivery across the Northern Province.',
            'Jaffna',
            '077-734-5678',
            'nallurbuild.lk',
            'NBM-2018-0045',
            true,
            [
                ['Cement Supply', 'Cement bags at wholesale prices with delivery.', 3750, 'fixed', 'Jaffna'],
                ['Red Clay Bricks', 'Traditional red clay bricks for construction.', 45, 'fixed', 'Jaffna'],
                ['Steel Bars', 'TMT steel reinforcement bars in all sizes.', null, 'negotiable', 'Jaffna'],
            ],
            [
                ['Materials for School Building', 'Supplied materials for a new school building in Jaffna.', 'Kokuvil', now()->subMonths(7)],
            ]
        );

        $this->createCompany(
            'Vanni Construction Co.',
            'general-contracting',
            'General contractor handling house construction, extensions, and renovation projects across Jaffna and Vanni regions.',
            'Jaffna',
            '077-645-6789',
            'vanniconstruction.lk',
            'VCC-2021-0098',
            false,
            [
                ['House Building', 'Complete house construction services in Jaffna.', 16500000, 'per_project', 'Jaffna'],
                ['House Extension', 'Single and double storey extensions.', 3500000, 'per_project', 'Jaffna'],
                ['Roof Repairs', 'Roof repair and waterproofing services.', 90000, 'per_project', 'Jaffna'],
            ],
            [
                ['Two-Storey Home', 'Completed modern two-storey family home.', 'Chavakachcheri', now()->subMonths(9)],
            ]
        );

        $this->createCompany(
            'Thilaka Plumbing & Sanitation',
            'plumbing-sanitation',
            'Professional plumbing and sanitation services for homes, hotels and commercial buildings throughout Jaffna.',
            'Jaffna',
            '077-556-7890',
            'thilakaplumbing.lk',
            'TPS-2022-0066',
            true,
            [
                ['Bathroom Fitting', 'Complete bathroom and sanitary fitting.', 100000, 'per_project', 'Jaffna'],
                ['Pipeline Installation', 'Water supply pipeline installation.', 75000, 'per_project', 'Jaffna'],
                ['Water Tank Repair', 'Overhead tank installation and repair.', 50000, 'per_project', 'Jaffna'],
            ],
            [
                ['Hotel Plumbing Upgrade', 'Full plumbing upgrade for a Jaffna hotel.', 'Jaffna', now()->subMonths(3)],
            ]
        );
    }

    private function createCompany(
        string $name,
        string $categorySlug,
        string $description,
        string $city,
        string $phone,
        ?string $website,
        string $regNo,
        bool $verified,
        array $listings,
        array $projects
    ): void {
        $email = Str::slug($name) . '@promart.lk';

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => 'password',
                'role' => 'company',
                'phone' => $phone,
            ]
        );

        $category = Category::where('slug', $categorySlug)->first();

        $company = Company::updateOrCreate(
            ['user_id' => $user->id],
            [
                'category_id' => $category->id,
                'company_name' => $name,
                'slug' => Str::slug($name),
                'description' => $description,
                'registration_no' => $regNo,
                'phone' => $phone,
                'website' => $website,
                'address' => 'Main Street, ' . $city,
                'city' => $city,
                'logo' => 'logos/' . Str::slug($name) . '.svg',
                'is_verified' => $verified,
                'is_active' => true,
                'verified_at' => $verified ? now()->subMonths(rand(1, 12)) : null,
            ]
        );

        foreach ($listings as $i => [$title, $desc, $price, $priceType, $location]) {
            Listing::updateOrCreate(
                ['company_id' => $company->id, 'title' => $title],
                [
                    'category_id' => $category->id,
                    'slug' => Str::slug($title) . '-' . $company->id,
                    'description' => $desc,
                    'price' => $price,
                    'price_type' => $priceType === 'per_square_feet' ? 'fixed' : $priceType,
                    'location' => $location,
                    'is_approved' => true,
                    'is_active' => true,
                ]
            );
        }

        foreach ($projects as [$title, $desc, $loc, $completedAt]) {
            Project::updateOrCreate(
                ['company_id' => $company->id, 'title' => $title],
                [
                    'description' => $desc,
                    'location' => $loc,
                    'completed_at' => $completedAt,
                ]
            );
        }
    }
}