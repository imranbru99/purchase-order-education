<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PurchaseOrderEducationRecord;
use App\Models\PurchaseOrderEducationParty;
use App\Models\PurchaseOrderEducationCash;
use App\Models\PurchaseOrderEducationCrew;
use App\Models\PurchaseOrderEducationSupply;
use App\Models\PurchaseOrderEducationDiary;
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
                'name' => 'Boldroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6300000366',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@purchase-order-education.test'],
            [
                'name' => 'Hana Suzuki Boldroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+63000003661',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@purchase-order-education.test'],
            [
                'name' => 'Kenji Sato Boldroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+63000003662',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boldroom',
            'legal_name' => 'Boldroom Purchase Order Education',
            'tagline' => 'Purchase Order Education in Manila',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Philippines',
            'city' => 'Manila',
            'currency' => 'PHP',
            'address' => '466 Ayala Avenue, Manila, Philippines',
            'timezone' => 'Asia/Manila',
            'locale' => 'en_PH',
            'company_phone' => '+6300000366',
            'company_email' => 'hello@purchase-order-education.test',
            'whatsapp' => '6300000366',
            'service_area' => 'Manila, Philippines',
            'tax_name' => 'VAT',
            'tax_rate' => '12',
            'invoice_prefix' => 'BOLD-0366',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PurchaseOrderEducationRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Education record 1 · Hana Suzuki Boldroom · Boldroom'],
            [
                'po_number' => 'Purchase Order Education record 1 · Hana Suzuki Boldroom · Boldroom',
                'vendor_name' => 'Hana Suzuki Boldroom',
                'line_count' => 8,
                'received_qty' => 8,
                'opened_on' => '2026-12-16',
                'channel_name' => 'Hana Suzuki Boldroom'
            ]
        );
        PurchaseOrderEducationRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Education record 2 · Kenji Sato Boldroom · Boldroom'],
            [
                'po_number' => 'Purchase Order Education record 2 · Kenji Sato Boldroom · Boldroom',
                'vendor_name' => 'Kenji Sato Boldroom',
                'line_count' => 13,
                'received_qty' => 13,
                'opened_on' => '2026-12-17',
                'channel_name' => 'Kenji Sato Boldroom'
            ]
        );
        PurchaseOrderEducationRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Education record 3 · Mei Suzuki Boldroom · Boldroom'],
            [
                'po_number' => 'Purchase Order Education record 3 · Mei Suzuki Boldroom · Boldroom',
                'vendor_name' => 'Mei Suzuki Boldroom',
                'line_count' => 18,
                'received_qty' => 18,
                'opened_on' => '2026-12-18',
                'channel_name' => 'Mei Suzuki Boldroom'
            ]
        );
        PurchaseOrderEducationRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Education record 4 · Sora Sato Boldroom · Boldroom'],
            [
                'po_number' => 'Purchase Order Education record 4 · Sora Sato Boldroom · Boldroom',
                'vendor_name' => 'Sora Sato Boldroom',
                'line_count' => 23,
                'received_qty' => 23,
                'opened_on' => '2026-12-19',
                'channel_name' => 'Sora Sato Boldroom'
            ]
        );
        PurchaseOrderEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Purchase Order Education party 1 · Minh Suzuki Boldroom · Boldroom'],
            [
                'learner_name' => 'Purchase Order Education party 1 · Minh Suzuki Boldroom · Boldroom',
                'guardian_name' => 'Minh Suzuki Boldroom',
                'attendance_pct' => 8,
                'enrolled_on' => '2026-12-16',
                'balance_due' => 2205.00,
                'external_ref' => 'Manila External reference 1'
            ]
        );
        PurchaseOrderEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Purchase Order Education party 2 · Aya Sato Boldroom · Boldroom'],
            [
                'learner_name' => 'Purchase Order Education party 2 · Aya Sato Boldroom · Boldroom',
                'guardian_name' => 'Aya Sato Boldroom',
                'attendance_pct' => 13,
                'enrolled_on' => '2026-12-17',
                'balance_due' => 2229.00,
                'external_ref' => 'Manila External reference 2'
            ]
        );
        PurchaseOrderEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Purchase Order Education party 3 · Wei Suzuki Boldroom · Boldroom'],
            [
                'learner_name' => 'Purchase Order Education party 3 · Wei Suzuki Boldroom · Boldroom',
                'guardian_name' => 'Wei Suzuki Boldroom',
                'attendance_pct' => 18,
                'enrolled_on' => '2026-12-18',
                'balance_due' => 2253.00,
                'external_ref' => 'Manila External reference 3'
            ]
        );
        PurchaseOrderEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Purchase Order Education party 4 · Haruto Sato Boldroom · Boldroom'],
            [
                'learner_name' => 'Purchase Order Education party 4 · Haruto Sato Boldroom · Boldroom',
                'guardian_name' => 'Haruto Sato Boldroom',
                'attendance_pct' => 23,
                'enrolled_on' => '2026-12-19',
                'balance_due' => 2277.00,
                'external_ref' => 'Manila External reference 4'
            ]
        );
        PurchaseOrderEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Purchase Order Education cash 1 · Linh Suzuki Boldroom · Boldroom'],
            [
                'reference_code' => 'Purchase Order Education cash 1 · Linh Suzuki Boldroom · Boldroom',
                'receipt_sent' => true,
                'late_fee' => 2216.00,
                'due_on' => '2026-12-16',
                'net_amount' => 2216.00,
                'paid_amount' => 2216.00
            ]
        );
        PurchaseOrderEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Purchase Order Education cash 2 · Jiwoo Sato Boldroom · Boldroom'],
            [
                'reference_code' => 'Purchase Order Education cash 2 · Jiwoo Sato Boldroom · Boldroom',
                'receipt_sent' => false,
                'late_fee' => 2240.00,
                'due_on' => '2026-12-17',
                'net_amount' => 2240.00,
                'paid_amount' => 2240.00
            ]
        );
        PurchaseOrderEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Purchase Order Education cash 3 · An Suzuki Boldroom · Boldroom'],
            [
                'reference_code' => 'Purchase Order Education cash 3 · An Suzuki Boldroom · Boldroom',
                'receipt_sent' => true,
                'late_fee' => 2264.00,
                'due_on' => '2026-12-18',
                'net_amount' => 2264.00,
                'paid_amount' => 2264.00
            ]
        );
        PurchaseOrderEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Purchase Order Education cash 4 · Riku Sato Boldroom · Boldroom'],
            [
                'reference_code' => 'Purchase Order Education cash 4 · Riku Sato Boldroom · Boldroom',
                'receipt_sent' => false,
                'late_fee' => 2288.00,
                'due_on' => '2026-12-19',
                'net_amount' => 2288.00,
                'paid_amount' => 2288.00
            ]
        );
        PurchaseOrderEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Purchase Order Education crew 1 · Hana Suzuki Boldroom · Boldroom'],
            [
                'phone_no' => 'Purchase Order Education crew 1 · Hana Suzuki Boldroom · Boldroom',
                'skill_name' => 'Hana Suzuki Boldroom',
                'overtime_ok' => true,
                'badge_code' => 'Manila Badge 1',
                'emergency_name' => 'Hana Suzuki Boldroom',
                'hourly_rate' => 2227.00
            ]
        );
        PurchaseOrderEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Purchase Order Education crew 2 · Kenji Sato Boldroom · Boldroom'],
            [
                'phone_no' => 'Purchase Order Education crew 2 · Kenji Sato Boldroom · Boldroom',
                'skill_name' => 'Kenji Sato Boldroom',
                'overtime_ok' => false,
                'badge_code' => 'Manila Badge 2',
                'emergency_name' => 'Kenji Sato Boldroom',
                'hourly_rate' => 2251.00
            ]
        );
        PurchaseOrderEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Purchase Order Education crew 3 · Mei Suzuki Boldroom · Boldroom'],
            [
                'phone_no' => 'Purchase Order Education crew 3 · Mei Suzuki Boldroom · Boldroom',
                'skill_name' => 'Mei Suzuki Boldroom',
                'overtime_ok' => true,
                'badge_code' => 'Manila Badge 3',
                'emergency_name' => 'Mei Suzuki Boldroom',
                'hourly_rate' => 2275.00
            ]
        );
        PurchaseOrderEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Purchase Order Education crew 4 · Sora Sato Boldroom · Boldroom'],
            [
                'phone_no' => 'Purchase Order Education crew 4 · Sora Sato Boldroom · Boldroom',
                'skill_name' => 'Sora Sato Boldroom',
                'overtime_ok' => false,
                'badge_code' => 'Manila Badge 4',
                'emergency_name' => 'Sora Sato Boldroom',
                'hourly_rate' => 2299.00
            ]
        );
        PurchaseOrderEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Purchase Order Education supply 1 · Minh Suzuki Boldroom · Boldroom'],
            [
                'warehouse_name' => 'Purchase Order Education supply 1 · Minh Suzuki Boldroom · Boldroom',
                'supply_note' => 'Purchase Order Education supply 1 · Minh Suzuki Boldroom · Boldroom is a education row for Boldroom in Manila, Philippines. The amount on this row is 2238.00 PHP. It belongs on the Suppliers · Purchase Order Education book and is not reused by another application.',
                'pack_qty' => 8,
                'lead_days' => 8,
                'preferred' => true,
                'min_order' => 8
            ]
        );
        PurchaseOrderEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Purchase Order Education supply 2 · Aya Sato Boldroom · Boldroom'],
            [
                'warehouse_name' => 'Purchase Order Education supply 2 · Aya Sato Boldroom · Boldroom',
                'supply_note' => 'Purchase Order Education supply 2 · Aya Sato Boldroom · Boldroom is a education row for Boldroom in Manila, Philippines. The amount on this row is 2262.00 PHP. It belongs on the Suppliers · Purchase Order Education book and is not reused by another application.',
                'pack_qty' => 13,
                'lead_days' => 13,
                'preferred' => false,
                'min_order' => 13
            ]
        );
        PurchaseOrderEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Purchase Order Education supply 3 · Wei Suzuki Boldroom · Boldroom'],
            [
                'warehouse_name' => 'Purchase Order Education supply 3 · Wei Suzuki Boldroom · Boldroom',
                'supply_note' => 'Purchase Order Education supply 3 · Wei Suzuki Boldroom · Boldroom is a education row for Boldroom in Manila, Philippines. The amount on this row is 2286.00 PHP. It belongs on the Suppliers · Purchase Order Education book and is not reused by another application.',
                'pack_qty' => 18,
                'lead_days' => 18,
                'preferred' => true,
                'min_order' => 18
            ]
        );
        PurchaseOrderEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Purchase Order Education supply 4 · Haruto Sato Boldroom · Boldroom'],
            [
                'warehouse_name' => 'Purchase Order Education supply 4 · Haruto Sato Boldroom · Boldroom',
                'supply_note' => 'Purchase Order Education supply 4 · Haruto Sato Boldroom · Boldroom is a education row for Boldroom in Manila, Philippines. The amount on this row is 2310.00 PHP. It belongs on the Suppliers · Purchase Order Education book and is not reused by another application.',
                'pack_qty' => 23,
                'lead_days' => 23,
                'preferred' => false,
                'min_order' => 23
            ]
        );
        PurchaseOrderEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Purchase Order Education diary 1 · Linh Suzuki Boldroom · Boldroom'],
            [
                'owner_name' => 'Purchase Order Education diary 1 · Linh Suzuki Boldroom · Boldroom',
                'closed_flag' => true,
                'entry_body' => 'Purchase Order Education diary 1 · Linh Suzuki Boldroom · Boldroom is a education row for Boldroom in Manila, Philippines. The amount on this row is 2249.00 PHP. It belongs on the Diary · Boldroom book and is not reused by another application.',
                'witness_name' => 'Linh Suzuki Boldroom',
                'minutes_spent' => 8,
                'next_step' => 'Manila Next step 1'
            ]
        );
        PurchaseOrderEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Purchase Order Education diary 2 · Jiwoo Sato Boldroom · Boldroom'],
            [
                'owner_name' => 'Purchase Order Education diary 2 · Jiwoo Sato Boldroom · Boldroom',
                'closed_flag' => false,
                'entry_body' => 'Purchase Order Education diary 2 · Jiwoo Sato Boldroom · Boldroom is a education row for Boldroom in Manila, Philippines. The amount on this row is 2273.00 PHP. It belongs on the Diary · Boldroom book and is not reused by another application.',
                'witness_name' => 'Jiwoo Sato Boldroom',
                'minutes_spent' => 13,
                'next_step' => 'Manila Next step 2'
            ]
        );
        PurchaseOrderEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Purchase Order Education diary 3 · An Suzuki Boldroom · Boldroom'],
            [
                'owner_name' => 'Purchase Order Education diary 3 · An Suzuki Boldroom · Boldroom',
                'closed_flag' => true,
                'entry_body' => 'Purchase Order Education diary 3 · An Suzuki Boldroom · Boldroom is a education row for Boldroom in Manila, Philippines. The amount on this row is 2297.00 PHP. It belongs on the Diary · Boldroom book and is not reused by another application.',
                'witness_name' => 'An Suzuki Boldroom',
                'minutes_spent' => 18,
                'next_step' => 'Manila Next step 3'
            ]
        );
        PurchaseOrderEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Purchase Order Education diary 4 · Riku Sato Boldroom · Boldroom'],
            [
                'owner_name' => 'Purchase Order Education diary 4 · Riku Sato Boldroom · Boldroom',
                'closed_flag' => false,
                'entry_body' => 'Purchase Order Education diary 4 · Riku Sato Boldroom · Boldroom is a education row for Boldroom in Manila, Philippines. The amount on this row is 2321.00 PHP. It belongs on the Diary · Boldroom book and is not reused by another application.',
                'witness_name' => 'Riku Sato Boldroom',
                'minutes_spent' => 23,
                'next_step' => 'Manila Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'purchase-order-education-open'],
            [
                'title' => 'How Boldroom opens Purchase Order Education',
                'excerpt' => 'Manila is where Boldroom put Purchase Order Education. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Boldroom in Manila runs Purchase Order Education from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'purchase-order-education-monday'],
            [
                'title' => 'Purchase Order Education Monday checklist',
                'category' => 'education',
                'body' => 'Open Purchase Order Education, then Money · Boldroom, then Diary · Boldroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
