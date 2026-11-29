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
                'phone' => '(612) 555-0411',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@etchmark.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0411',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'bench@etchmark.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0411',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Etchmark Engraving',
            'company_phone' => '(612) 555-0411',
            'company_email' => 'hello@etchmark.example',
            'whatsapp' => '16125550411',
            'service_area' => 'Minneapolis, St. Paul, Bloomington, Edina & Twin Cities',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Stainless Tag Blank', 'sku' => 'EG-SS-TAG', 'category' => 'inventory', 'unit_cost' => 2.4, 'unit_price' => 0, 'stock_qty' => 220],
            ['name' => 'Brass Plate 2x3', 'sku' => 'EG-BR-23', 'category' => 'inventory', 'unit_cost' => 3.1, 'unit_price' => 0, 'stock_qty' => 140],
            ['name' => 'Acrylic Award Blank', 'sku' => 'EG-AC-AW', 'category' => 'inventory', 'unit_cost' => 8.5, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Laser Metal Job', 'sku' => 'SVC-LASER', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Acrylic Award Engrave', 'sku' => 'SVC-ACRY', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Glass Etch Set', 'sku' => 'SVC-GLASS', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 38, 'stock_qty' => 999],
            ['name' => 'Nameplate Run', 'sku' => 'SVC-NPLT', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Rush Slot Fee', 'sku' => 'SVC-RUSH', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Olson', 'email' => 'dana@northstarhr.example', 'phone' => '(612) 555-6101', 'company' => 'Northstar HR', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '90 S 7th St'],
            ['name' => 'Kai Berg', 'email' => 'kai.berg@example.com', 'phone' => '(651) 555-6110', 'company' => null, 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '340 W 7th St'],
            ['name' => 'Priya Seth', 'email' => 'ops@bloomingtonlab.example', 'phone' => '(952) 555-6122', 'company' => 'Bloomington Lab', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '8100 24th Ave S'],
            ['name' => 'Nate Folsom', 'email' => 'nate@edinashop.example', 'phone' => '(952) 555-6133', 'company' => 'Edina Shop Works', 'city' => 'Edina', 'state' => 'MN', 'zip' => '55424', 'address' => '50th & France'],
            ['name' => 'Lila Quinn', 'email' => 'lila.quinn@example.com', 'phone' => '(612) 555-6144', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55414', 'address' => '1200 SE University'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Employee nameplates — Northstar HR', 'service_type' => 'nameplate', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Glass etch set — Berg gifts', 'service_type' => 'glass', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 180],
            ['customer' => 2, 'title' => 'Asset tags — Bloomington Lab', 'service_type' => 'laser_metal', 'status' => 'quoted', 'sq_ft' => 120, 'quoted_amount' => 960],
            ['customer' => 3, 'title' => 'Wood sign — Edina Shop', 'service_type' => 'wood', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 220, 'final_amount' => 210],
            ['customer' => 4, 'title' => 'Acrylic awards — Quinn event', 'service_type' => 'acrylic', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 520, 'final_amount' => 520],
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
                    'notes' => 'Seeded demo job for Etchmark ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Proof review — Northstar plates'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'proof',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — Quinn acrylic awards'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why We Proof Every Name List Twice',
                'excerpt' => 'Spelling is the product.',
                'cover' => 'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?auto=format&fit=crop&w=1200&q=80',
                'body' => "Etchmark closes fonts and layouts before Twin Cities laser time starts.",
            ],
            [
                'title' => 'Matching Depth to Metal Thickness',
                'excerpt' => 'Settings beat guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Stainless and brass tickets store depth and fill so repeats match.",
            ],
            [
                'title' => 'Rush Slots Without Chaos',
                'excerpt' => 'Calendar first.',
                'cover' => 'https://images.pexels.com/photos/1094767/pexels-photo-1094767.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'body' => "Rush fees only open when a proof window and operator are free.",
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
            ['category' => 'issues', 'title' => 'Engraving too shallow on stainless', 'body' => "1. Confirm wattage and passes.
2. Clean oil film.
3. Re-run test coupon.
4. Update ticket settings."],
            ['category' => 'issues', 'title' => 'Wrong name on award blank', 'body' => "Quarantine piece, match proof PDF, re-cut from confirmed list, credit if needed."],
            ['category' => 'guides', 'title' => 'Prep checklist before laser day', 'body' => "1. Confirm spelling proof.
2. Pull blanks by SKU.
3. Load vector file.
4. Book pickup window."],
            ['category' => 'guides', 'title' => 'From quote to pickup', 'body' => "Quote.
Proof.
Material pull.
Engrave.
QC.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create engraving jobs.
3. Schedule proof and pickup.
4. Track blanks.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: bench notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Blank inventory shows zero mid-run', 'body' => "Recount bins. Adjust stock. Hold lots against open jobs."],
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
