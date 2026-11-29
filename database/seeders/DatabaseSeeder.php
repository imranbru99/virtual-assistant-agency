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
                'phone' => '(512) 555-0265',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@relaydeskassistants.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0265',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'pods@relaydeskassistants.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0265',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Relaydesk Assistants',
            'company_phone' => '(512) 555-0265',
            'company_email' => 'hello@relaydeskassistants.example',
            'whatsapp' => '15125550265',
            'service_area' => 'Austin, Round Rock, remote US founders & teams',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Inbox Triage — 20h Retainer', 'sku' => 'VA-INBOX', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Calendar Ops — 15h Retainer', 'sku' => 'VA-CAL', 'category' => 'service', 'unit_cost' => 300, 'unit_price' => 950, 'stock_qty' => 999],
            ['name' => 'Research Brief Pack', 'sku' => 'VA-RES', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Light Bookkeeping Support', 'sku' => 'VA-BK', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 850, 'stock_qty' => 999],
            ['name' => 'Travel Desk Month', 'sku' => 'VA-TRAV', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'Surge Hours Block (10)', 'sku' => 'VA-SURGE', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 700, 'stock_qty' => 999],
            ['name' => 'SOP Print Kit', 'sku' => 'SUP-SOP', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Headset / Tool Kit', 'sku' => 'SUP-HS', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 20],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Taylor Brooks', 'email' => 'taylor@example.com', 'phone' => '(512) 555-3801', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '300 W 6th St'],
            ['name' => 'Jamie Ortiz', 'email' => 'jamie@roundrockops.example', 'phone' => '(512) 555-3810', 'company' => 'Round Rock Ops', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main'],
            ['name' => 'Alex Rivera', 'email' => 'ops@austinfounders.org', 'phone' => '(512) 555-3899', 'company' => 'Austin Founders Guild', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1400 E 6th'],
            ['name' => 'Casey Nguyen', 'email' => 'casey.nguyen@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1800 S Lamar'],
            ['name' => 'Morgan Diaz', 'email' => 'morgan@hillcountry.io', 'phone' => '(512) 555-3177', 'company' => 'Hill Country IO', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78746', 'address' => '3500 Bee Cave Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Inbox retainer — Taylor Brooks', 'service_type' => 'inbox', 'status' => 'scheduled', 'sq_ft' => 20, 'quoted_amount' => 1200],
            ['customer' => 1, 'title' => 'Calendar ops — Round Rock Ops', 'service_type' => 'calendar', 'status' => 'in_progress', 'sq_ft' => 15, 'quoted_amount' => 950],
            ['customer' => 2, 'title' => 'Research pack — Austin Founders Guild', 'service_type' => 'research', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 650],
            ['customer' => 3, 'title' => 'Travel desk — Casey Nguyen', 'service_type' => 'travel', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 780, 'final_amount' => 780],
            ['customer' => 4, 'title' => 'Surge block — Hill Country IO', 'service_type' => 'surge', 'status' => 'invoiced', 'sq_ft' => 10, 'quoted_amount' => 700, 'final_amount' => 700],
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
                    'notes' => 'Seeded demo job for Relaydesk ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Match call — Taylor Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'SOP walkthrough — Round Rock Ops'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'onboarding',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'SOPs Make Coverage Survive Vacations',
                'excerpt' => 'A VA without a playbook is a single point of failure.',
                'cover' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Relaydesk stores client SOPs on the engagement so Austin founders keep coverage when someone is out.",
            ],
            [
                'title' => 'Hour Boards Beat Guesswork Invoices',
                'excerpt' => 'Retainers need visibility.',
                'cover' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP hour boards show used vs remaining hours before the month ends.",
            ],
            [
                'title' => 'Surge Weeks Without Dropped Threads',
                'excerpt' => 'Launches need backup seats.',
                'cover' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Surge blocks reserve assistants so inbox SLAs do not collapse mid-campaign.",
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
            ['category' => 'issues', 'title' => 'Inbox backlog after founder travel', 'body' => "1. Open a surge block.
2. Apply triage labels.
3. Draft priority replies.
4. Log hours against the retainer."],
            ['category' => 'issues', 'title' => 'Calendar double-book mid-week', 'body' => "Enforce buffer rules, resolve conflicts with stakeholders, and update the SOP."],
            ['category' => 'guides', 'title' => 'First two weeks with Relaydesk', 'body' => "1. Match call.
2. Tool access checklist.
3. SOP capture.
4. Weekly hour review."],
            ['category' => 'guides', 'title' => 'From research brief to ongoing pod', 'body' => "Brief request.
Delivery.
Feedback.
Retainer proposal.
Pod kickoff.
Invoice cadence."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create pod/engagement jobs.
3. Schedule match and SOP calls.
4. Track SOP kits and headsets.
5. Invoice retainers.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: pods, inventory, invoices, scheduling.
Staff: match and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Retainer hours exhausted early', 'body' => "Alert the client, propose a surge block, and pause non-critical tasks until approved."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
