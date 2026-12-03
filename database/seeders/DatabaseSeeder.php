<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ServiceMenuManagerRecord;
use App\Models\ServiceMenuManagerParty;
use App\Models\ServiceMenuManagerCash;
use App\Models\ServiceMenuManagerCrew;
use App\Models\ServiceMenuManagerSupply;
use App\Models\ServiceMenuManagerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Grovefield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6500000683',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@service-menu-manager.test'],
            [
                'name' => 'Hana Park Grovefield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+65000006831',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@service-menu-manager.test'],
            [
                'name' => 'Kenji Kim Grovefield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+65000006832',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Grovefield',
            'legal_name' => 'Grovefield Service Menu Manager',
            'tagline' => 'Service Menu Manager in Singapore',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Singapore',
            'city' => 'Singapore',
            'currency' => 'SGD',
            'address' => '783 Orchard Road, Singapore, Singapore',
            'timezone' => 'Asia/Singapore',
            'locale' => 'en_SG',
            'company_phone' => '+6500000683',
            'company_email' => 'hello@service-menu-manager.test',
            'whatsapp' => '6500000683',
            'service_area' => 'Singapore, Singapore',
            'tax_name' => 'GST',
            'tax_rate' => '9',
            'invoice_prefix' => 'GROV-0683',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ServiceMenuManagerRecord::query()->updateOrCreate(
            ['dish_name' => 'Service Menu Manager record 1 · Hana Park Grovefield · Grovefield'],
            [
                'dish_name' => 'Service Menu Manager record 1 · Hana Park Grovefield · Grovefield',
                'course_name' => 'starter',
                'allergen_note' => 'Singapore Allergens 1',
                'recipe_note' => 'Service Menu Manager record 1 · Hana Park Grovefield · Grovefield is a salon and wellness row for Grovefield in Singapore, Singapore. The amount on this row is 3417.00 SGD. It belongs on the Service Menu Manager book and is not reused by another application.',
                'window_start' => '2026-12-09 08:15:00',
                'external_ref' => 'Singapore External reference 1'
            ]
        );
        ServiceMenuManagerRecord::query()->updateOrCreate(
            ['dish_name' => 'Service Menu Manager record 2 · Kenji Kim Grovefield · Grovefield'],
            [
                'dish_name' => 'Service Menu Manager record 2 · Kenji Kim Grovefield · Grovefield',
                'course_name' => 'main',
                'allergen_note' => 'Singapore Allergens 2',
                'recipe_note' => 'Service Menu Manager record 2 · Kenji Kim Grovefield · Grovefield is a salon and wellness row for Grovefield in Singapore, Singapore. The amount on this row is 3441.00 SGD. It belongs on the Service Menu Manager book and is not reused by another application.',
                'window_start' => '2026-12-10 09:15:00',
                'external_ref' => 'Singapore External reference 2'
            ]
        );
        ServiceMenuManagerRecord::query()->updateOrCreate(
            ['dish_name' => 'Service Menu Manager record 3 · Mei Park Grovefield · Grovefield'],
            [
                'dish_name' => 'Service Menu Manager record 3 · Mei Park Grovefield · Grovefield',
                'course_name' => 'side',
                'allergen_note' => 'Singapore Allergens 3',
                'recipe_note' => 'Service Menu Manager record 3 · Mei Park Grovefield · Grovefield is a salon and wellness row for Grovefield in Singapore, Singapore. The amount on this row is 3465.00 SGD. It belongs on the Service Menu Manager book and is not reused by another application.',
                'window_start' => '2026-12-11 10:15:00',
                'external_ref' => 'Singapore External reference 3'
            ]
        );
        ServiceMenuManagerRecord::query()->updateOrCreate(
            ['dish_name' => 'Service Menu Manager record 4 · Sora Kim Grovefield · Grovefield'],
            [
                'dish_name' => 'Service Menu Manager record 4 · Sora Kim Grovefield · Grovefield',
                'course_name' => 'dessert',
                'allergen_note' => 'Singapore Allergens 4',
                'recipe_note' => 'Service Menu Manager record 4 · Sora Kim Grovefield · Grovefield is a salon and wellness row for Grovefield in Singapore, Singapore. The amount on this row is 3489.00 SGD. It belongs on the Service Menu Manager book and is not reused by another application.',
                'window_start' => '2026-12-12 11:15:00',
                'external_ref' => 'Singapore External reference 4'
            ]
        );
        ServiceMenuManagerParty::query()->updateOrCreate(
            ['account_name' => 'Service Menu Manager party 1 · Minh Park Grovefield · Grovefield'],
            [
                'account_name' => 'Service Menu Manager party 1 · Minh Park Grovefield · Grovefield',
                'contact_name' => 'Minh Park Grovefield',
                'owner_name' => 'Minh Park Grovefield',
                'handler_name' => 'Minh Park Grovefield',
                'window_start' => '2026-12-09 08:15:00',
                'window_end' => '2026-12-09 08:15:00'
            ]
        );
        ServiceMenuManagerParty::query()->updateOrCreate(
            ['account_name' => 'Service Menu Manager party 2 · Aya Kim Grovefield · Grovefield'],
            [
                'account_name' => 'Service Menu Manager party 2 · Aya Kim Grovefield · Grovefield',
                'contact_name' => 'Aya Kim Grovefield',
                'owner_name' => 'Aya Kim Grovefield',
                'handler_name' => 'Aya Kim Grovefield',
                'window_start' => '2026-12-10 09:15:00',
                'window_end' => '2026-12-10 09:15:00'
            ]
        );
        ServiceMenuManagerParty::query()->updateOrCreate(
            ['account_name' => 'Service Menu Manager party 3 · Wei Park Grovefield · Grovefield'],
            [
                'account_name' => 'Service Menu Manager party 3 · Wei Park Grovefield · Grovefield',
                'contact_name' => 'Wei Park Grovefield',
                'owner_name' => 'Wei Park Grovefield',
                'handler_name' => 'Wei Park Grovefield',
                'window_start' => '2026-12-11 10:15:00',
                'window_end' => '2026-12-11 10:15:00'
            ]
        );
        ServiceMenuManagerParty::query()->updateOrCreate(
            ['account_name' => 'Service Menu Manager party 4 · Haruto Kim Grovefield · Grovefield'],
            [
                'account_name' => 'Service Menu Manager party 4 · Haruto Kim Grovefield · Grovefield',
                'contact_name' => 'Haruto Kim Grovefield',
                'owner_name' => 'Haruto Kim Grovefield',
                'handler_name' => 'Haruto Kim Grovefield',
                'window_start' => '2026-12-12 11:15:00',
                'window_end' => '2026-12-12 11:15:00'
            ]
        );
        ServiceMenuManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Service Menu Manager cash 1 · Linh Park Grovefield · Grovefield'],
            [
                'payer_name' => 'Service Menu Manager cash 1 · Linh Park Grovefield · Grovefield',
                'due_on' => '2026-12-09',
                'net_amount' => 3439.00,
                'reference_code' => 'Singapore Reference 1',
                'chase_on' => '2026-12-09',
                'receipt_sent' => true
            ]
        );
        ServiceMenuManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Service Menu Manager cash 2 · Jiwoo Kim Grovefield · Grovefield'],
            [
                'payer_name' => 'Service Menu Manager cash 2 · Jiwoo Kim Grovefield · Grovefield',
                'due_on' => '2026-12-10',
                'net_amount' => 3463.00,
                'reference_code' => 'Singapore Reference 2',
                'chase_on' => '2026-12-10',
                'receipt_sent' => false
            ]
        );
        ServiceMenuManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Service Menu Manager cash 3 · An Park Grovefield · Grovefield'],
            [
                'payer_name' => 'Service Menu Manager cash 3 · An Park Grovefield · Grovefield',
                'due_on' => '2026-12-11',
                'net_amount' => 3487.00,
                'reference_code' => 'Singapore Reference 3',
                'chase_on' => '2026-12-11',
                'receipt_sent' => true
            ]
        );
        ServiceMenuManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Service Menu Manager cash 4 · Riku Kim Grovefield · Grovefield'],
            [
                'payer_name' => 'Service Menu Manager cash 4 · Riku Kim Grovefield · Grovefield',
                'due_on' => '2026-12-12',
                'net_amount' => 3511.00,
                'reference_code' => 'Singapore Reference 4',
                'chase_on' => '2026-12-12',
                'receipt_sent' => false
            ]
        );
        ServiceMenuManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Service Menu Manager crew 1 · Hana Park Grovefield · Grovefield'],
            [
                'role_title' => 'Service Menu Manager crew 1 · Hana Park Grovefield · Grovefield',
                'hourly_rate' => 3450.00,
                'hired_on' => '2026-12-09',
                'skill_name' => 'Hana Park Grovefield',
                'badge_code' => 'Singapore Badge 1',
                'language_name' => 'Hana Park Grovefield'
            ]
        );
        ServiceMenuManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Service Menu Manager crew 2 · Kenji Kim Grovefield · Grovefield'],
            [
                'role_title' => 'Service Menu Manager crew 2 · Kenji Kim Grovefield · Grovefield',
                'hourly_rate' => 3474.00,
                'hired_on' => '2026-12-10',
                'skill_name' => 'Kenji Kim Grovefield',
                'badge_code' => 'Singapore Badge 2',
                'language_name' => 'Kenji Kim Grovefield'
            ]
        );
        ServiceMenuManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Service Menu Manager crew 3 · Mei Park Grovefield · Grovefield'],
            [
                'role_title' => 'Service Menu Manager crew 3 · Mei Park Grovefield · Grovefield',
                'hourly_rate' => 3498.00,
                'hired_on' => '2026-12-11',
                'skill_name' => 'Mei Park Grovefield',
                'badge_code' => 'Singapore Badge 3',
                'language_name' => 'Mei Park Grovefield'
            ]
        );
        ServiceMenuManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Service Menu Manager crew 4 · Sora Kim Grovefield · Grovefield'],
            [
                'role_title' => 'Service Menu Manager crew 4 · Sora Kim Grovefield · Grovefield',
                'hourly_rate' => 3522.00,
                'hired_on' => '2026-12-12',
                'skill_name' => 'Sora Kim Grovefield',
                'badge_code' => 'Singapore Badge 4',
                'language_name' => 'Sora Kim Grovefield'
            ]
        );
        ServiceMenuManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Service Menu Manager supply 1 · Minh Park Grovefield · Grovefield'],
            [
                'item_name' => 'Service Menu Manager supply 1 · Minh Park Grovefield · Grovefield',
                'pack_qty' => 55,
                'preferred' => true,
                'min_order' => 55,
                'contract_until' => '2026-12-09',
                'supply_note' => 'Service Menu Manager supply 1 · Minh Park Grovefield · Grovefield is a salon and wellness row for Grovefield in Singapore, Singapore. The amount on this row is 3461.00 SGD. It belongs on the Suppliers · Service Menu Manager book and is not reused by another application.'
            ]
        );
        ServiceMenuManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Service Menu Manager supply 2 · Aya Kim Grovefield · Grovefield'],
            [
                'item_name' => 'Service Menu Manager supply 2 · Aya Kim Grovefield · Grovefield',
                'pack_qty' => 60,
                'preferred' => false,
                'min_order' => 60,
                'contract_until' => '2026-12-10',
                'supply_note' => 'Service Menu Manager supply 2 · Aya Kim Grovefield · Grovefield is a salon and wellness row for Grovefield in Singapore, Singapore. The amount on this row is 3485.00 SGD. It belongs on the Suppliers · Service Menu Manager book and is not reused by another application.'
            ]
        );
        ServiceMenuManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Service Menu Manager supply 3 · Wei Park Grovefield · Grovefield'],
            [
                'item_name' => 'Service Menu Manager supply 3 · Wei Park Grovefield · Grovefield',
                'pack_qty' => 65,
                'preferred' => true,
                'min_order' => 65,
                'contract_until' => '2026-12-11',
                'supply_note' => 'Service Menu Manager supply 3 · Wei Park Grovefield · Grovefield is a salon and wellness row for Grovefield in Singapore, Singapore. The amount on this row is 3509.00 SGD. It belongs on the Suppliers · Service Menu Manager book and is not reused by another application.'
            ]
        );
        ServiceMenuManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Service Menu Manager supply 4 · Haruto Kim Grovefield · Grovefield'],
            [
                'item_name' => 'Service Menu Manager supply 4 · Haruto Kim Grovefield · Grovefield',
                'pack_qty' => 70,
                'preferred' => false,
                'min_order' => 70,
                'contract_until' => '2026-12-12',
                'supply_note' => 'Service Menu Manager supply 4 · Haruto Kim Grovefield · Grovefield is a salon and wellness row for Grovefield in Singapore, Singapore. The amount on this row is 3533.00 SGD. It belongs on the Suppliers · Service Menu Manager book and is not reused by another application.'
            ]
        );
        ServiceMenuManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Service Menu Manager diary 1 · Linh Park Grovefield · Grovefield'],
            [
                'location_name' => 'Service Menu Manager diary 1 · Linh Park Grovefield · Grovefield',
                'follow_up_on' => '2026-12-09',
                'closed_flag' => true,
                'minutes_spent' => 55,
                'next_step' => 'Singapore Next step 1',
                'happened_on' => '2026-12-09'
            ]
        );
        ServiceMenuManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Service Menu Manager diary 2 · Jiwoo Kim Grovefield · Grovefield'],
            [
                'location_name' => 'Service Menu Manager diary 2 · Jiwoo Kim Grovefield · Grovefield',
                'follow_up_on' => '2026-12-10',
                'closed_flag' => false,
                'minutes_spent' => 60,
                'next_step' => 'Singapore Next step 2',
                'happened_on' => '2026-12-10'
            ]
        );
        ServiceMenuManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Service Menu Manager diary 3 · An Park Grovefield · Grovefield'],
            [
                'location_name' => 'Service Menu Manager diary 3 · An Park Grovefield · Grovefield',
                'follow_up_on' => '2026-12-11',
                'closed_flag' => true,
                'minutes_spent' => 65,
                'next_step' => 'Singapore Next step 3',
                'happened_on' => '2026-12-11'
            ]
        );
        ServiceMenuManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Service Menu Manager diary 4 · Riku Kim Grovefield · Grovefield'],
            [
                'location_name' => 'Service Menu Manager diary 4 · Riku Kim Grovefield · Grovefield',
                'follow_up_on' => '2026-12-12',
                'closed_flag' => false,
                'minutes_spent' => 70,
                'next_step' => 'Singapore Next step 4',
                'happened_on' => '2026-12-12'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'service-menu-manager-open'],
            [
                'title' => 'How Grovefield opens Service Menu Manager',
                'excerpt' => 'Grovefield keeps Service Menu Manager on one screen so a salon and wellness team in Singapore can see jobs, stock, and cash together.',
                'body' => 'Grovefield in Singapore runs Service Menu Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'service-menu-manager-monday'],
            [
                'title' => 'Service Menu Manager Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Service Menu Manager, then Money · Grovefield, then Diary · Grovefield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
