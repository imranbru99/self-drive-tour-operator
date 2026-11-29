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
                'phone' => '(303) 555-2402',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@mileledger.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-2402',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tours@mileledger.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-2402',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Mileledger Self-Drive',
            'company_phone' => '(303) 555-2402',
            'company_email' => 'hello@mileledger.example',
            'whatsapp' => '13035552402',
            'service_area' => 'Denver, Front Range & Rocky Mountain self-drive tour corridors',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Route Brief', 'sku' => 'ML-BRIEF', 'category' => 'service', 'unit_cost' => 42, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Rental Match Desk', 'sku' => 'ML-RENT', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Scenic Stack', 'sku' => 'ML-SCEN', 'category' => 'service', 'unit_cost' => 48, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'ML-KIT', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Lodging Logistics', 'sku' => 'ML-LODGE', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 130, 'stock_qty' => 999],
            ['name' => 'Road Credit Pack', 'sku' => 'ML-ROAD', 'category' => 'supplies', 'unit_cost' => 100, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Private Planner Add-On', 'sku' => 'ML-PRIV', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Tour-Week Support Day', 'sku' => 'ML-SUP', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 80, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ruth Hale', 'email' => 'ruth@example.com', 'phone' => '(303) 555-3401', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Broadway'],
            ['name' => 'Mark Benton', 'email' => 'mark@frontclub.example', 'phone' => '(303) 555-3410', 'company' => 'Front Club Drivers', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Pearl St'],
            ['name' => 'Elena Vargas', 'email' => 'ops@rockyserve.example', 'phone' => '(303) 555-3499', 'company' => 'Rocky Serve Collective', 'city' => 'Fort Collins', 'state' => 'CO', 'zip' => '80524', 'address' => '200 Linden St'],
            ['name' => 'Daniel Cho', 'email' => 'daniel.cho@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Colorado Springs', 'state' => 'CO', 'zip' => '80903', 'address' => '28 S Tejon St'],
            ['name' => 'Grace Winters', 'email' => 'grace@mileledgnet.example', 'phone' => '(303) 555-3177', 'company' => 'Mileledger Network', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2500 Larimer St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 185],
            ['customer' => 1, 'title' => 'Rental - Front Club', 'service_type' => 'rental', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 320],
            ['customer' => 2, 'title' => 'Scenic - Rocky Serve', 'service_type' => 'scenic', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 155],
            ['customer' => 3, 'title' => 'Kit - Cho', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 55, 'final_amount' => 55],
            ['customer' => 4, 'title' => 'Lodge - Mileledger Net', 'service_type' => 'lodge', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 130, 'final_amount' => 130],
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
                    'notes' => 'Seeded demo job for Mileledger ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Rental - Front Club'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'rental',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Route Briefs Need Rental Windows on Day One',
                'excerpt' => 'A vague mile list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1200&q=80',
                'body' => "Mileledger keeps scenic holds and kit counts on one Denver board.",
            ],
            [
                'title' => 'Scenic Stacks Fail Without Backup Overlooks',
                'excerpt' => 'A pin alone is not a tour plan.',
                'cover' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Scenic jobs attach entry notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose cooler sizes.',
                'cover' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per tour.",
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
            ['category' => 'issues', 'title' => 'Rental cancelled after rooms locked', 'body' => "Open the rental desk, hold lodging, then update the tour with alternate cars."],
            ['category' => 'issues', 'title' => 'Road kit short mid-tour', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First self-drive brief checklist', 'body' => "1. List dates and miles.
2. Note guest count.
3. Share rental windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last scenic stop', 'body' => "Brief.
Rental match.
Scenic stack.
Kit routing.
Lodging logistics.
Tour-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create self-drive tours.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tours, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-tour', 'body' => "Reconcile issued packs against open tours, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
