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
                'phone' => '(608) 555-0172',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@taskbonddogs.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(608) 555-0172',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trainers@taskbonddogs.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(608) 555-0172',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Taskbond Service Dogs',
            'company_phone' => '(608) 555-0172',
            'company_email' => 'hello@taskbonddogs.example',
            'whatsapp' => '16085550172',
            'service_area' => 'Madison, Middleton, Sun Prairie, Fitchburg & South Central Wisconsin',
            'tax_rate' => '5.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Program Block (2hr)', 'sku' => 'SD-BLOCK', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Readiness Review Day', 'sku' => 'SD-READY', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Owner Mentoring Hour', 'sku' => 'SD-MENTOR', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Service Vest Kit', 'sku' => 'EQ-VEST', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 18],
            ['name' => 'Task Retrieve Toys Set', 'sku' => 'SUP-TASK', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 34, 'stock_qty' => 40],
            ['name' => 'Public Access ID Pack', 'sku' => 'DOC-PA', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 100],
            ['name' => 'Harness Fit Loaner', 'sku' => 'EQ-HAR', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 28, 'stock_qty' => 15],
            ['name' => 'Training Treat Case', 'sku' => 'SUP-TRT', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 70],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Sam Ortiz', 'email' => 'sam@example.com', 'phone' => '(608) 555-3301', 'company' => null, 'city' => 'Madison', 'state' => 'WI', 'zip' => '53703', 'address' => '100 State St'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@isthmushealth.org', 'phone' => '(608) 555-3310', 'company' => 'Isthmus Health Partners', 'city' => 'Madison', 'state' => 'WI', 'zip' => '53715', 'address' => '700 University Ave'],
            ['name' => 'Riley Quinn', 'email' => 'ops@middletonmobility.org', 'phone' => '(608) 555-3399', 'company' => 'Middleton Mobility Hub', 'city' => 'Middleton', 'state' => 'WI', 'zip' => '53562', 'address' => '7500 Hubbard Ave'],
            ['name' => 'Casey Nguyen', 'email' => 'casey.nguyen@example.com', 'phone' => '(608) 555-3188', 'company' => null, 'city' => 'Sun Prairie', 'state' => 'WI', 'zip' => '53590', 'address' => '300 Main St'],
            ['name' => 'Alex Rivera', 'email' => 'alex@fitchburgfamilies.org', 'phone' => '(608) 555-3177', 'company' => 'Fitchburg Families Network', 'city' => 'Fitchburg', 'state' => 'WI', 'zip' => '53711', 'address' => '5520 Lacy Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Foundation — Ortiz candidate', 'service_type' => 'foundation', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 2240],
            ['customer' => 1, 'title' => 'Alert tasks — Isthmus referral', 'service_type' => 'alert', 'status' => 'in_progress', 'sq_ft' => 10, 'quoted_amount' => 3100],
            ['customer' => 2, 'title' => 'Public access — Middleton routes', 'service_type' => 'public', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 1680],
            ['customer' => 3, 'title' => 'Owner mentoring — Sun Prairie', 'service_type' => 'owner', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 1920, 'final_amount' => 1880],
            ['customer' => 4, 'title' => 'Readiness review — Rivera team', 'service_type' => 'readiness', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 420, 'final_amount' => 420],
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
                    'notes' => 'Seeded demo job for Taskbond ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (5.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2) : 0,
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
            ['title' => 'Intake — Sam Ortiz team'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Public access block — Middleton'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'training',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Public Access Practice Should Actually Look Like',
                'excerpt' => 'Quiet competence beats flashy demos.',
                'cover' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Taskbond rehearses relief plans, spacing, and handler advocacy in real stores — not empty warehouses.",
            ],
            [
                'title' => 'Defining Task Criteria Before You Buy Gear',
                'excerpt' => 'Vests do not make a service dog.',
                'cover' => 'https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?auto=format&fit=crop&w=1200&q=80',
                'body' => "We write measurable task goals first so equipment supports the job instead of signaling prematurely.",
            ],
            [
                'title' => 'Owner-Trainer Mentoring Without Isolation',
                'excerpt' => 'Homework rubrics keep progress honest.',
                'cover' => 'https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?auto=format&fit=crop&w=1200&q=80',
                'body' => "Video reviews and clear criteria help handlers avoid months of guessing.",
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
            ['category' => 'issues', 'title' => 'Dog breaks focus in grocery aisles', 'body' => "1. Reduce duration of visits.
2. Return to foundation focus games.
3. Log distractors in the team record.
4. Schedule a shorter public access block."],
            ['category' => 'issues', 'title' => 'Alert reliability dropping at home', 'body' => "Review scent sample handling, rest days, and false-positive logs before adding new environments."],
            ['category' => 'guides', 'title' => 'Handler prep for first intake', 'body' => "1. Bring medical/disability context you are comfortable sharing.
2. List desired tasks.
3. Note dog age and temperament history.
4. Arrive with current vet records."],
            ['category' => 'guides', 'title' => 'From foundation to readiness review', 'body' => "Intake.
Foundation blocks.
Task shaping.
Public access.
Readiness review.
Maintenance plan."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add handlers/teams.
2. Create a training program job.
3. Schedule blocks.
4. Track vests and harnesses.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: teams, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Vest kit still assigned after graduation', 'body' => "Return kits on completed programs. Adjust stock. Close open equipment holds."],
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
