<?php

namespace Database\Seeders;

use App\Models\Inquiry;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    public function run(): void
    {
        $seed = [
            // company_id => [statuses]
            1 => ['replied', 'solved', 'replied', 'new'],
            2 => ['solved', 'closed', 'replied'],
            3 => ['solved', 'replied', 'solved', 'closed', 'new'],
            4 => ['replied', 'new', 'new'],
            5 => ['solved', 'replied'],
            6 => ['new', 'replied'],
            7 => ['replied', 'replied', 'solved'],
            8 => ['new', 'new'],
            9 => ['solved', 'solved', 'closed'],
            10 => ['replied', 'replied', 'replied', 'new'],
            11 => ['solved', 'new'],
            12 => ['replied'],
            13 => ['replied', 'replied', 'solved'],
        ];

        $names = [
            'Kasun Perera', 'Amal Fernando', 'Nadeesha Silva', 'Roshan Jayasuriya', 'Sajith Kumar',
            'Ishara Bandara', 'Priyantha Dias', 'Mohan Raj', 'Sinthuja Vimalan', 'Niroshan Thambiah',
            'Arun Sivapalan', 'Tharani Yogeswaran', 'Kulasingam Suthan', 'Vivek Ramesh', 'Anojan Nimal',
        ];

        $messages = [
            'Looking for a reliable contractor for my house construction in Colombo.',
            'We need an estimate for our office renovation project.',
            'Please contact me regarding your services, I have a project in mind.',
            'Interested in your company for a foundation works project.',
            'Need a quote for electrical wiring of a new home.',
        ];

        foreach ($seed as $companyId => $statuses) {
            $used = 0;
            foreach ($statuses as $status) {
                $i = ($companyId + $used) % count($names);
                $j = ($companyId + $used) % count($messages);

                $base = Inquiry::firstOrCreate(
                    [
                        'company_id' => $companyId,
                        'email' => strtolower(str_replace(' ', '.', $names[$i])) . '@gmail.com',
                        'subject' => 'Service inquiry',
                    ],
                    [
                        'name' => $names[$i],
                        'phone' => '07' . str_pad((string) (($companyId * 37 + $used * 11) % 9000000 + 1000000), 7, '0', STR_PAD_LEFT),
                        'message' => $messages[$j],
                        'status' => $status,
                        'reply' => in_array($status, ['replied', 'solved', 'closed']) ? 'Thank you for your interest. Please call us to discuss your project in detail.' : null,
                        'created_at' => now()->subDays($used + 1),
                    ]
                );

                if ($base->wasRecentlyCreated) {
                    $used++;
                }
            }
        }
    }
}