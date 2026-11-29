<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(305) 555-0413',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@shellglow.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(305) 555-0413',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@shellglow.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(305) 555-0413',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Shellglow Nails',
            'company_phone' => '(305) 555-0413',
            'company_email' => 'hello@shellglow.example',
            'whatsapp' => '13055550413',
            'service_area' => 'Miami Beach, South Beach, Wynwood & Brickell',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Classic Mani Ticket', 'sku' => 'SG-MANI', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Gel Mani Ticket', 'sku' => 'SG-GEL', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Pedicure Ticket', 'sku' => 'SG-PEDI', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 60, 'stock_qty' => 999],
            ['name' => 'Nail Art Add-On', 'sku' => 'SG-ART', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Gel Polish Bottle', 'sku' => 'SUP-GEL', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 0, 'stock_qty' => 220],
            ['name' => 'Cuticle Oil Retail', 'sku' => 'RTL-OIL', 'category' => 'retail', 'unit_cost' => 4, 'unit_price' => 16, 'stock_qty' => 70],
            ['name' => 'Hand Cream Retail', 'sku' => 'RTL-CRM', 'category' => 'retail', 'unit_cost' => 5, 'unit_price' => 18, 'stock_qty' => 55],
            ['name' => 'UV Lamp Station Kit', 'sku' => 'EQ-UV', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 8],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Sofia Reyes', 'email' => 'sofia@example.com', 'phone' => '(305) 555-3301', 'company' => null, 'city' => 'Miami Beach', 'state' => 'FL', 'zip' => '33139', 'address' => '1000 Ocean Dr'],
            ['name' => 'Maya Chen', 'email' => 'maya@wynwoodevents.example', 'phone' => '(305) 555-3310', 'company' => 'Wynwood Events', 'city' => 'Miami', 'state' => 'FL', 'zip' => '33127', 'address' => '250 NW 24th St'],
            ['name' => 'Priya Nair', 'email' => 'ops@brickellflats.example', 'phone' => '(305) 555-3399', 'company' => 'Brickell Flats', 'city' => 'Miami', 'state' => 'FL', 'zip' => '33131', 'address' => '1001 Brickell Bay'],
            ['name' => 'Grace Holt', 'email' => 'grace.holt@example.com', 'phone' => '(305) 555-3188', 'company' => null, 'city' => 'Miami Beach', 'state' => 'FL', 'zip' => '33140', 'address' => '5000 Collins Ave'],
            ['name' => 'Lena Orth', 'email' => 'lena@southbeachpm.example', 'phone' => '(305) 555-3177', 'company' => 'South Beach PM', 'city' => 'Miami Beach', 'state' => 'FL', 'zip' => '33139', 'address' => '1200 Washington Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Gel + art — Reyes', 'service_type' => 'art', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 80],
            ['customer' => 1, 'title' => 'Pedicure package — Wynwood Events', 'service_type' => 'pedi', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 120],
            ['customer' => 2, 'title' => 'Soft gel set — Brickell Flats', 'service_type' => 'ext', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 95],
            ['customer' => 3, 'title' => 'Classic mani — Holt', 'service_type' => 'mani', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 35, 'final_amount' => 35],
            ['customer' => 4, 'title' => 'Gel fill — South Beach PM', 'service_type' => 'fill', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 45, 'final_amount' => 45],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Shellglow ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Gel art — Reyes'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(13, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pedicure — Wynwood Events'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Humidity and Gel Longevity on Miami Beach',
                'excerpt' => 'Salt air and pools test every cure.',
                'cover' => 'https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=1200&q=80',
                'body' => "Shellglow paces cure times and aftercare so weekend water does not mean Monday chips.",
            ],
            [
                'title' => 'Why Shade Notes Matter for Fills',
                'excerpt' => 'Matching last month should not be a guess.',
                'cover' => 'https://images.unsplash.com/photo-1519014816548-bf5fe059798b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We store brand and shade on the ticket for consistent fills.",
            ],
            [
                'title' => 'Art Needs Minutes — Not Wishful Booking',
                'excerpt' => 'Detail work deserves a real slot.',
                'cover' => 'https://images.unsplash.com/photo-1632345031435-8727f6897d53?auto=format&fit=crop&w=1200&q=80',
                'body' => "Art appointments are paced so design quality is not sacrificed for volume.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Gel lifting at free edge', 'body' => "Avoid peeling gel. Book a fill early. Check for moisture under the plate."],
            ['category' => 'issues', 'title' => 'Polish chips in two days', 'body' => "Ask about prep and top coat. Avoid hot showers immediately after classic polish."],
            ['category' => 'guides', 'title' => 'Prep for gel appointment', 'body' => "1. Arrive with clean nails.
2. Bring shade or art references.
3. Note allergies.
4. Plan for cure time."],
            ['category' => 'guides', 'title' => 'From desk to dry', 'body' => "Check-in.
Service.
Cure.
Aftercare.
Next fill booking."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a station ticket.
3. Schedule techs.
4. Track polish and retail.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: station notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Popular shade shows zero stock', 'body' => "Check open tickets. Reorder bestsellers. Adjust stock_qty after inventory."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
