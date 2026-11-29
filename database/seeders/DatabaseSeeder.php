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
                'phone' => '(303) 555-0147',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cedarflareallergy.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0147',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'frontdesk@cedarflareallergy.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0147',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedarflare Allergy Clinic',
            'company_phone' => '(303) 555-0147',
            'company_email' => 'hello@cedarflareallergy.example',
            'whatsapp' => '13035550147',
            'service_area' => 'Denver, Aurora, Boulder, Littleton & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Allergy Consult Visit', 'sku' => 'ALG-CONSULT', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Skin Test Panel', 'sku' => 'ALG-SKIN', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Immunotherapy Shot Visit', 'sku' => 'ALG-SHOT', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Extract Vial Prep', 'sku' => 'SUP-VIAL', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Epinephrine Training Kit', 'sku' => 'SUP-EPI', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 40],
            ['name' => 'Peak Flow Meter Loan', 'sku' => 'EQ-PFM', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 25],
            ['name' => 'Food Label Guide Pack', 'sku' => 'DOC-FOOD', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 120],
            ['name' => 'Flare Action Plan Pack', 'sku' => 'DOC-FLARE', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Wynkoop St'],
            ['name' => 'Omar Delgado', 'email' => 'omar@highlinepeds.com', 'phone' => '(303) 555-3310', 'company' => 'Highline Pediatrics', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '12000 E Mississippi Ave'],
            ['name' => 'Ruth Patel', 'email' => 'ops@boulderfamilycare.com', 'phone' => '(303) 555-3399', 'company' => 'Boulder Family Care', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '910 13th St'],
            ['name' => 'Jonas Reed', 'email' => 'jonas.reed@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Littleton', 'state' => 'CO', 'zip' => '80120', 'address' => '2250 W Main St'],
            ['name' => 'Elena Vargas', 'email' => 'elena@frontangeasthma.org', 'phone' => '(303) 555-3177', 'company' => 'Front Range Asthma Network', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '3000 Lawrence St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Allergy consult — spring pollen', 'service_type' => 'consult', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 220],
            ['customer' => 1, 'title' => 'Skin testing — Highline referral', 'service_type' => 'skin_test', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 380],
            ['customer' => 2, 'title' => 'Immunotherapy buildup — Maya', 'service_type' => 'immunotherapy', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 980],
            ['customer' => 3, 'title' => 'Asthma-allergy plan — school age', 'service_type' => 'asthma', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 410, 'final_amount' => 400],
            ['customer' => 4, 'title' => 'Food allergy education — family', 'service_type' => 'food_ed', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 185, 'final_amount' => 180],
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
                    'notes' => 'Seeded demo job for Cedarflare ERP.',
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
            ['title' => 'Consult — Maya Chen pollen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Shot clinic — Highline referral'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'shot',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Time Allergy Testing to Colorado Pollen',
                'excerpt' => 'Season windows beat random panels.',
                'cover' => 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cedarflare schedules testing when exposures are meaningful so results drive therapy instead of noise.",
            ],
            [
                'title' => 'What Belongs on a Shot Clinic Checklist',
                'excerpt' => 'Vial lots, wait times, and flare notes.',
                'cover' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every immunotherapy visit logs dose, lot, and wait observation so escalation stays safe.",
            ],
            [
                'title' => 'Food Allergy Education Families Actually Reuse',
                'excerpt' => 'Checklists beat one-time lectures.',
                'cover' => 'https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We send label and cross-contact guides patients can reopen before travel or school events.",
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
            ['category' => 'issues', 'title' => 'Shot reaction during wait window', 'body' => "1. Follow clinic standing orders.
2. Document lot and dose.
3. Adjust escalation plan.
4. Notify the covering clinician."],
            ['category' => 'issues', 'title' => 'Patient missed three shot visits', 'body' => "Reschedule with a rebuild plan, confirm vial expiry, and update the care job timeline."],
            ['category' => 'guides', 'title' => 'Prep for first allergy consult', 'body' => "1. List seasons and symptoms.
2. Bring prior labs.
3. Note pets and home HVAC.
4. Arrive without antihistamines if instructed."],
            ['category' => 'guides', 'title' => 'From testing to immunotherapy', 'body' => "Consult.
Testing.
Results visit.
Consent.
Vial prep.
Shot schedule.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create a care plan job.
3. Schedule consults and shot clinics.
4. Track vial inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: front desk and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Vial inventory shows zero mid-buildup', 'body' => "Reconcile open immunotherapy jobs holding vials. Adjust stock after physical count. Check expired lots."],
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
