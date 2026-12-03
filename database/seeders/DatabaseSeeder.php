<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ApprovalProfessionalRecord;
use App\Models\ApprovalProfessionalParty;
use App\Models\ApprovalProfessionalCash;
use App\Models\ApprovalProfessionalCrew;
use App\Models\ApprovalProfessionalSupply;
use App\Models\ApprovalProfessionalDiary;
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
                'name' => 'Beacongate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000628',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@approval-professional.test'],
            [
                'name' => 'Amara Bello Beacongate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000006281',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@approval-professional.test'],
            [
                'name' => 'Chika Diallo Beacongate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000006282',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beacongate',
            'legal_name' => 'Beacongate Approval Professional',
            'tagline' => 'Approval Professional in Nairobi',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '728 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000628',
            'company_email' => 'hello@approval-professional.test',
            'whatsapp' => '25400000628',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'BEAC-0628',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ApprovalProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Approval Professional record 1 · Amara Bello Beacongate · Beacongate'],
            [
                'matter_code' => 'Approval Professional record 1 · Amara Bello Beacongate · Beacongate',
                'opened_on' => '2026-12-08',
                'hours_logged' => 2372.00,
                'fee_amount' => 2372.00,
                'billable' => true,
                'approved_flag' => true
            ]
        );
        ApprovalProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Approval Professional record 2 · Chika Diallo Beacongate · Beacongate'],
            [
                'matter_code' => 'Approval Professional record 2 · Chika Diallo Beacongate · Beacongate',
                'opened_on' => '2026-12-09',
                'hours_logged' => 2396.00,
                'fee_amount' => 2396.00,
                'billable' => false,
                'approved_flag' => false
            ]
        );
        ApprovalProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Approval Professional record 3 · Kwame Bello Beacongate · Beacongate'],
            [
                'matter_code' => 'Approval Professional record 3 · Kwame Bello Beacongate · Beacongate',
                'opened_on' => '2026-12-10',
                'hours_logged' => 2420.00,
                'fee_amount' => 2420.00,
                'billable' => true,
                'approved_flag' => true
            ]
        );
        ApprovalProfessionalRecord::query()->updateOrCreate(
            ['matter_code' => 'Approval Professional record 4 · Amina Diallo Beacongate · Beacongate'],
            [
                'matter_code' => 'Approval Professional record 4 · Amina Diallo Beacongate · Beacongate',
                'opened_on' => '2026-12-11',
                'hours_logged' => 2444.00,
                'fee_amount' => 2444.00,
                'billable' => false,
                'approved_flag' => false
            ]
        );
        ApprovalProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Approval Professional party 1 · Jelani Bello Beacongate · Beacongate'],
            [
                'account_name' => 'Approval Professional party 1 · Jelani Bello Beacongate · Beacongate',
                'contact_name' => 'Jelani Bello Beacongate',
                'reference_code' => 'Nairobi Reference 1',
                'quantity_count' => 90,
                'money_amount' => 2383.00,
                'window_end' => '2026-12-08 08:15:00'
            ]
        );
        ApprovalProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Approval Professional party 2 · Zuri Diallo Beacongate · Beacongate'],
            [
                'account_name' => 'Approval Professional party 2 · Zuri Diallo Beacongate · Beacongate',
                'contact_name' => 'Zuri Diallo Beacongate',
                'reference_code' => 'Nairobi Reference 2',
                'quantity_count' => 5,
                'money_amount' => 2407.00,
                'window_end' => '2026-12-09 09:15:00'
            ]
        );
        ApprovalProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Approval Professional party 3 · Kofi Bello Beacongate · Beacongate'],
            [
                'account_name' => 'Approval Professional party 3 · Kofi Bello Beacongate · Beacongate',
                'contact_name' => 'Kofi Bello Beacongate',
                'reference_code' => 'Nairobi Reference 3',
                'quantity_count' => 10,
                'money_amount' => 2431.00,
                'window_end' => '2026-12-10 10:15:00'
            ]
        );
        ApprovalProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Approval Professional party 4 · Ayo Diallo Beacongate · Beacongate'],
            [
                'account_name' => 'Approval Professional party 4 · Ayo Diallo Beacongate · Beacongate',
                'contact_name' => 'Ayo Diallo Beacongate',
                'reference_code' => 'Nairobi Reference 4',
                'quantity_count' => 15,
                'money_amount' => 2455.00,
                'window_end' => '2026-12-11 11:15:00'
            ]
        );
        ApprovalProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Approval Professional cash 1 · Imani Bello Beacongate · Beacongate'],
            [
                'money_title' => 'Approval Professional cash 1 · Imani Bello Beacongate · Beacongate',
                'method_name' => 'cash',
                'reference_code' => 'Nairobi Reference 1',
                'chase_on' => '2026-12-08',
                'receipt_sent' => true,
                'late_fee' => 2394.00
            ]
        );
        ApprovalProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Approval Professional cash 2 · Thabo Diallo Beacongate · Beacongate'],
            [
                'money_title' => 'Approval Professional cash 2 · Thabo Diallo Beacongate · Beacongate',
                'method_name' => 'card',
                'reference_code' => 'Nairobi Reference 2',
                'chase_on' => '2026-12-09',
                'receipt_sent' => false,
                'late_fee' => 2418.00
            ]
        );
        ApprovalProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Approval Professional cash 3 · Nia Bello Beacongate · Beacongate'],
            [
                'money_title' => 'Approval Professional cash 3 · Nia Bello Beacongate · Beacongate',
                'method_name' => 'transfer',
                'reference_code' => 'Nairobi Reference 3',
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'late_fee' => 2442.00
            ]
        );
        ApprovalProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Approval Professional cash 4 · Sefu Diallo Beacongate · Beacongate'],
            [
                'money_title' => 'Approval Professional cash 4 · Sefu Diallo Beacongate · Beacongate',
                'method_name' => 'credit',
                'reference_code' => 'Nairobi Reference 4',
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'late_fee' => 2466.00
            ]
        );
        ApprovalProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Approval Professional crew 1 · Amara Bello Beacongate · Beacongate'],
            [
                'role_title' => 'Approval Professional crew 1 · Amara Bello Beacongate · Beacongate',
                'shift_name' => 'open',
                'hourly_rate' => 2405.00,
                'phone_no' => 'Nairobi Phone 1',
                'review_on' => '2026-12-08',
                'badge_code' => 'Nairobi Badge 1'
            ]
        );
        ApprovalProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Approval Professional crew 2 · Chika Diallo Beacongate · Beacongate'],
            [
                'role_title' => 'Approval Professional crew 2 · Chika Diallo Beacongate · Beacongate',
                'shift_name' => 'mid',
                'hourly_rate' => 2429.00,
                'phone_no' => 'Nairobi Phone 2',
                'review_on' => '2026-12-09',
                'badge_code' => 'Nairobi Badge 2'
            ]
        );
        ApprovalProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Approval Professional crew 3 · Kwame Bello Beacongate · Beacongate'],
            [
                'role_title' => 'Approval Professional crew 3 · Kwame Bello Beacongate · Beacongate',
                'shift_name' => 'close',
                'hourly_rate' => 2453.00,
                'phone_no' => 'Nairobi Phone 3',
                'review_on' => '2026-12-10',
                'badge_code' => 'Nairobi Badge 3'
            ]
        );
        ApprovalProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Approval Professional crew 4 · Amina Diallo Beacongate · Beacongate'],
            [
                'role_title' => 'Approval Professional crew 4 · Amina Diallo Beacongate · Beacongate',
                'shift_name' => 'night',
                'hourly_rate' => 2477.00,
                'phone_no' => 'Nairobi Phone 4',
                'review_on' => '2026-12-11',
                'badge_code' => 'Nairobi Badge 4'
            ]
        );
        ApprovalProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Professional supply 1 · Jelani Bello Beacongate · Beacongate'],
            [
                'item_name' => 'Approval Professional supply 1 · Jelani Bello Beacongate · Beacongate',
                'sku_code' => 'Nairobi Supplier SKU 1',
                'pack_qty' => 90,
                'contact_name' => 'Jelani Bello Beacongate',
                'contract_until' => '2026-12-08',
                'supply_note' => 'Approval Professional supply 1 · Jelani Bello Beacongate · Beacongate is a professional services row for Beacongate in Nairobi, Kenya. The amount on this row is 2416.00 KES. It belongs on the Suppliers · Approval Professional book and is not reused by another application.'
            ]
        );
        ApprovalProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Professional supply 2 · Zuri Diallo Beacongate · Beacongate'],
            [
                'item_name' => 'Approval Professional supply 2 · Zuri Diallo Beacongate · Beacongate',
                'sku_code' => 'Nairobi Supplier SKU 2',
                'pack_qty' => 5,
                'contact_name' => 'Zuri Diallo Beacongate',
                'contract_until' => '2026-12-09',
                'supply_note' => 'Approval Professional supply 2 · Zuri Diallo Beacongate · Beacongate is a professional services row for Beacongate in Nairobi, Kenya. The amount on this row is 2440.00 KES. It belongs on the Suppliers · Approval Professional book and is not reused by another application.'
            ]
        );
        ApprovalProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Professional supply 3 · Kofi Bello Beacongate · Beacongate'],
            [
                'item_name' => 'Approval Professional supply 3 · Kofi Bello Beacongate · Beacongate',
                'sku_code' => 'Nairobi Supplier SKU 3',
                'pack_qty' => 10,
                'contact_name' => 'Kofi Bello Beacongate',
                'contract_until' => '2026-12-10',
                'supply_note' => 'Approval Professional supply 3 · Kofi Bello Beacongate · Beacongate is a professional services row for Beacongate in Nairobi, Kenya. The amount on this row is 2464.00 KES. It belongs on the Suppliers · Approval Professional book and is not reused by another application.'
            ]
        );
        ApprovalProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Approval Professional supply 4 · Ayo Diallo Beacongate · Beacongate'],
            [
                'item_name' => 'Approval Professional supply 4 · Ayo Diallo Beacongate · Beacongate',
                'sku_code' => 'Nairobi Supplier SKU 4',
                'pack_qty' => 15,
                'contact_name' => 'Ayo Diallo Beacongate',
                'contract_until' => '2026-12-11',
                'supply_note' => 'Approval Professional supply 4 · Ayo Diallo Beacongate · Beacongate is a professional services row for Beacongate in Nairobi, Kenya. The amount on this row is 2488.00 KES. It belongs on the Suppliers · Approval Professional book and is not reused by another application.'
            ]
        );
        ApprovalProfessionalDiary::query()->updateOrCreate(
            ['location_name' => 'Approval Professional diary 1 · Imani Bello Beacongate · Beacongate'],
            [
                'location_name' => 'Approval Professional diary 1 · Imani Bello Beacongate · Beacongate',
                'entry_body' => 'Approval Professional diary 1 · Imani Bello Beacongate · Beacongate is a professional services row for Beacongate in Nairobi, Kenya. The amount on this row is 2427.00 KES. It belongs on the Diary · Beacongate book and is not reused by another application.',
                'severity' => 'info',
                'minutes_spent' => 90,
                'happened_on' => '2026-12-08',
                'happened_at' => '2026-12-08 08:15:00'
            ]
        );
        ApprovalProfessionalDiary::query()->updateOrCreate(
            ['location_name' => 'Approval Professional diary 2 · Thabo Diallo Beacongate · Beacongate'],
            [
                'location_name' => 'Approval Professional diary 2 · Thabo Diallo Beacongate · Beacongate',
                'entry_body' => 'Approval Professional diary 2 · Thabo Diallo Beacongate · Beacongate is a professional services row for Beacongate in Nairobi, Kenya. The amount on this row is 2451.00 KES. It belongs on the Diary · Beacongate book and is not reused by another application.',
                'severity' => 'watch',
                'minutes_spent' => 5,
                'happened_on' => '2026-12-09',
                'happened_at' => '2026-12-09 09:15:00'
            ]
        );
        ApprovalProfessionalDiary::query()->updateOrCreate(
            ['location_name' => 'Approval Professional diary 3 · Nia Bello Beacongate · Beacongate'],
            [
                'location_name' => 'Approval Professional diary 3 · Nia Bello Beacongate · Beacongate',
                'entry_body' => 'Approval Professional diary 3 · Nia Bello Beacongate · Beacongate is a professional services row for Beacongate in Nairobi, Kenya. The amount on this row is 2475.00 KES. It belongs on the Diary · Beacongate book and is not reused by another application.',
                'severity' => 'act',
                'minutes_spent' => 10,
                'happened_on' => '2026-12-10',
                'happened_at' => '2026-12-10 10:15:00'
            ]
        );
        ApprovalProfessionalDiary::query()->updateOrCreate(
            ['location_name' => 'Approval Professional diary 4 · Sefu Diallo Beacongate · Beacongate'],
            [
                'location_name' => 'Approval Professional diary 4 · Sefu Diallo Beacongate · Beacongate',
                'entry_body' => 'Approval Professional diary 4 · Sefu Diallo Beacongate · Beacongate is a professional services row for Beacongate in Nairobi, Kenya. The amount on this row is 2499.00 KES. It belongs on the Diary · Beacongate book and is not reused by another application.',
                'severity' => 'stop',
                'minutes_spent' => 15,
                'happened_on' => '2026-12-11',
                'happened_at' => '2026-12-11 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'approval-professional-open'],
            [
                'title' => 'How Beacongate opens Approval Professional',
                'excerpt' => 'Approval Professional at Beacongate is how a Nairobi office opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Beacongate in Nairobi runs Approval Professional from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'approval-professional-monday'],
            [
                'title' => 'Approval Professional Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Approval Professional, then Money · Beacongate, then Diary · Beacongate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
