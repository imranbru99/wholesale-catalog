<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleCatalogRecord;
use App\Models\WholesaleCatalogParty;
use App\Models\WholesaleCatalogCash;
use App\Models\WholesaleCatalogCrew;
use App\Models\WholesaleCatalogSupply;
use App\Models\WholesaleCatalogDiary;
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
                'name' => 'Driftdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000830',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-catalog.test'],
            [
                'name' => 'Amina Ali Driftdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000008301',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-catalog.test'],
            [
                'name' => 'Yusuf Akter Driftdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000008302',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Driftdock',
            'legal_name' => 'Driftdock Wholesale Catalog',
            'tagline' => 'Wholesale Catalog in Mumbai',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '930 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000830',
            'company_email' => 'hello@wholesale-catalog.test',
            'whatsapp' => '9100000830',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'DRIF-0830',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleCatalogRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Catalog record 1 · Amina Ali Driftdock · Driftdock'],
            [
                'order_no' => 'Wholesale Catalog record 1 · Amina Ali Driftdock · Driftdock',
                'account_name' => 'Amina Ali Driftdock',
                'location_name' => 'Amina Ali Driftdock',
                'handler_name' => 'Amina Ali Driftdock',
                'tax_amount' => 1410.00,
                'sequence_no' => 22
            ]
        );
        WholesaleCatalogRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Catalog record 2 · Yusuf Akter Driftdock · Driftdock'],
            [
                'order_no' => 'Wholesale Catalog record 2 · Yusuf Akter Driftdock · Driftdock',
                'account_name' => 'Yusuf Akter Driftdock',
                'location_name' => 'Yusuf Akter Driftdock',
                'handler_name' => 'Yusuf Akter Driftdock',
                'tax_amount' => 1434.00,
                'sequence_no' => 27
            ]
        );
        WholesaleCatalogRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Catalog record 3 · Noor Ali Driftdock · Driftdock'],
            [
                'order_no' => 'Wholesale Catalog record 3 · Noor Ali Driftdock · Driftdock',
                'account_name' => 'Noor Ali Driftdock',
                'location_name' => 'Noor Ali Driftdock',
                'handler_name' => 'Noor Ali Driftdock',
                'tax_amount' => 1458.00,
                'sequence_no' => 32
            ]
        );
        WholesaleCatalogRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Catalog record 4 · Farid Akter Driftdock · Driftdock'],
            [
                'order_no' => 'Wholesale Catalog record 4 · Farid Akter Driftdock · Driftdock',
                'account_name' => 'Farid Akter Driftdock',
                'location_name' => 'Farid Akter Driftdock',
                'handler_name' => 'Farid Akter Driftdock',
                'tax_amount' => 1482.00,
                'sequence_no' => 37
            ]
        );
        WholesaleCatalogParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Catalog party 1 · Hana Ali Driftdock · Driftdock'],
            [
                'account_name' => 'Wholesale Catalog party 1 · Hana Ali Driftdock · Driftdock',
                'contact_name' => 'Hana Ali Driftdock',
                'location_name' => 'Hana Ali Driftdock',
                'approved_flag' => true,
                'source_name' => 'Hana Ali Driftdock',
                'sequence_no' => 22
            ]
        );
        WholesaleCatalogParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Catalog party 2 · Imran Akter Driftdock · Driftdock'],
            [
                'account_name' => 'Wholesale Catalog party 2 · Imran Akter Driftdock · Driftdock',
                'contact_name' => 'Imran Akter Driftdock',
                'location_name' => 'Imran Akter Driftdock',
                'approved_flag' => false,
                'source_name' => 'Imran Akter Driftdock',
                'sequence_no' => 27
            ]
        );
        WholesaleCatalogParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Catalog party 3 · Sadia Ali Driftdock · Driftdock'],
            [
                'account_name' => 'Wholesale Catalog party 3 · Sadia Ali Driftdock · Driftdock',
                'contact_name' => 'Sadia Ali Driftdock',
                'location_name' => 'Sadia Ali Driftdock',
                'approved_flag' => true,
                'source_name' => 'Sadia Ali Driftdock',
                'sequence_no' => 32
            ]
        );
        WholesaleCatalogParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Catalog party 4 · Rahim Akter Driftdock · Driftdock'],
            [
                'account_name' => 'Wholesale Catalog party 4 · Rahim Akter Driftdock · Driftdock',
                'contact_name' => 'Rahim Akter Driftdock',
                'location_name' => 'Rahim Akter Driftdock',
                'approved_flag' => false,
                'source_name' => 'Rahim Akter Driftdock',
                'sequence_no' => 37
            ]
        );
        WholesaleCatalogCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Catalog cash 1 · Lamia Ali Driftdock · Driftdock'],
            [
                'reference_code' => 'Wholesale Catalog cash 1 · Lamia Ali Driftdock · Driftdock',
                'money_note' => 'Wholesale Catalog cash 1 · Lamia Ali Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1432.00 INR. It belongs on the Money · Driftdock book and is not reused by another application.',
                'due_on' => '2026-12-21',
                'net_amount' => 1432.00,
                'tax_amount' => 1432.00,
                'money_state' => 'draft'
            ]
        );
        WholesaleCatalogCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Catalog cash 2 · Kabir Akter Driftdock · Driftdock'],
            [
                'reference_code' => 'Wholesale Catalog cash 2 · Kabir Akter Driftdock · Driftdock',
                'money_note' => 'Wholesale Catalog cash 2 · Kabir Akter Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1456.00 INR. It belongs on the Money · Driftdock book and is not reused by another application.',
                'due_on' => '2026-12-22',
                'net_amount' => 1456.00,
                'tax_amount' => 1456.00,
                'money_state' => 'sent'
            ]
        );
        WholesaleCatalogCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Catalog cash 3 · Nusrat Ali Driftdock · Driftdock'],
            [
                'reference_code' => 'Wholesale Catalog cash 3 · Nusrat Ali Driftdock · Driftdock',
                'money_note' => 'Wholesale Catalog cash 3 · Nusrat Ali Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1480.00 INR. It belongs on the Money · Driftdock book and is not reused by another application.',
                'due_on' => '2026-12-23',
                'net_amount' => 1480.00,
                'tax_amount' => 1480.00,
                'money_state' => 'partial'
            ]
        );
        WholesaleCatalogCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Catalog cash 4 · Tariq Akter Driftdock · Driftdock'],
            [
                'reference_code' => 'Wholesale Catalog cash 4 · Tariq Akter Driftdock · Driftdock',
                'money_note' => 'Wholesale Catalog cash 4 · Tariq Akter Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1504.00 INR. It belongs on the Money · Driftdock book and is not reused by another application.',
                'due_on' => '2026-12-24',
                'net_amount' => 1504.00,
                'tax_amount' => 1504.00,
                'money_state' => 'paid'
            ]
        );
        WholesaleCatalogCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Catalog crew 1 · Amina Ali Driftdock · Driftdock'],
            [
                'phone_no' => 'Wholesale Catalog crew 1 · Amina Ali Driftdock · Driftdock',
                'hours_week' => 22,
                'review_on' => '2026-12-21',
                'overtime_ok' => true,
                'emergency_name' => 'Amina Ali Driftdock',
                'hourly_rate' => 1443.00
            ]
        );
        WholesaleCatalogCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Catalog crew 2 · Yusuf Akter Driftdock · Driftdock'],
            [
                'phone_no' => 'Wholesale Catalog crew 2 · Yusuf Akter Driftdock · Driftdock',
                'hours_week' => 27,
                'review_on' => '2026-12-22',
                'overtime_ok' => false,
                'emergency_name' => 'Yusuf Akter Driftdock',
                'hourly_rate' => 1467.00
            ]
        );
        WholesaleCatalogCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Catalog crew 3 · Noor Ali Driftdock · Driftdock'],
            [
                'phone_no' => 'Wholesale Catalog crew 3 · Noor Ali Driftdock · Driftdock',
                'hours_week' => 32,
                'review_on' => '2026-12-23',
                'overtime_ok' => true,
                'emergency_name' => 'Noor Ali Driftdock',
                'hourly_rate' => 1491.00
            ]
        );
        WholesaleCatalogCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Catalog crew 4 · Farid Akter Driftdock · Driftdock'],
            [
                'phone_no' => 'Wholesale Catalog crew 4 · Farid Akter Driftdock · Driftdock',
                'hours_week' => 37,
                'review_on' => '2026-12-24',
                'overtime_ok' => false,
                'emergency_name' => 'Farid Akter Driftdock',
                'hourly_rate' => 1515.00
            ]
        );
        WholesaleCatalogSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Wholesale Catalog supply 1 · Hana Ali Driftdock · Driftdock'],
            [
                'warehouse_name' => 'Wholesale Catalog supply 1 · Hana Ali Driftdock · Driftdock',
                'currency_code' => 'Mumbai Currency 1',
                'pack_qty' => 22,
                'last_cost' => 1454.00,
                'contract_until' => '2026-12-21',
                'quality_ok' => true
            ]
        );
        WholesaleCatalogSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Wholesale Catalog supply 2 · Imran Akter Driftdock · Driftdock'],
            [
                'warehouse_name' => 'Wholesale Catalog supply 2 · Imran Akter Driftdock · Driftdock',
                'currency_code' => 'Mumbai Currency 2',
                'pack_qty' => 27,
                'last_cost' => 1478.00,
                'contract_until' => '2026-12-22',
                'quality_ok' => false
            ]
        );
        WholesaleCatalogSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Wholesale Catalog supply 3 · Sadia Ali Driftdock · Driftdock'],
            [
                'warehouse_name' => 'Wholesale Catalog supply 3 · Sadia Ali Driftdock · Driftdock',
                'currency_code' => 'Mumbai Currency 3',
                'pack_qty' => 32,
                'last_cost' => 1502.00,
                'contract_until' => '2026-12-23',
                'quality_ok' => true
            ]
        );
        WholesaleCatalogSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Wholesale Catalog supply 4 · Rahim Akter Driftdock · Driftdock'],
            [
                'warehouse_name' => 'Wholesale Catalog supply 4 · Rahim Akter Driftdock · Driftdock',
                'currency_code' => 'Mumbai Currency 4',
                'pack_qty' => 37,
                'last_cost' => 1526.00,
                'contract_until' => '2026-12-24',
                'quality_ok' => false
            ]
        );
        WholesaleCatalogDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Catalog diary 1 · Lamia Ali Driftdock · Driftdock'],
            [
                'owner_name' => 'Wholesale Catalog diary 1 · Lamia Ali Driftdock · Driftdock',
                'follow_up_on' => '2026-12-21',
                'entry_body' => 'Wholesale Catalog diary 1 · Lamia Ali Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1465.00 INR. It belongs on the Diary · Driftdock book and is not reused by another application.',
                'witness_name' => 'Lamia Ali Driftdock',
                'public_flag' => true,
                'diary_note' => 'Wholesale Catalog diary 1 · Lamia Ali Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1465.00 INR. It belongs on the Diary · Driftdock book and is not reused by another application.'
            ]
        );
        WholesaleCatalogDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Catalog diary 2 · Kabir Akter Driftdock · Driftdock'],
            [
                'owner_name' => 'Wholesale Catalog diary 2 · Kabir Akter Driftdock · Driftdock',
                'follow_up_on' => '2026-12-22',
                'entry_body' => 'Wholesale Catalog diary 2 · Kabir Akter Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1489.00 INR. It belongs on the Diary · Driftdock book and is not reused by another application.',
                'witness_name' => 'Kabir Akter Driftdock',
                'public_flag' => false,
                'diary_note' => 'Wholesale Catalog diary 2 · Kabir Akter Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1489.00 INR. It belongs on the Diary · Driftdock book and is not reused by another application.'
            ]
        );
        WholesaleCatalogDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Catalog diary 3 · Nusrat Ali Driftdock · Driftdock'],
            [
                'owner_name' => 'Wholesale Catalog diary 3 · Nusrat Ali Driftdock · Driftdock',
                'follow_up_on' => '2026-12-23',
                'entry_body' => 'Wholesale Catalog diary 3 · Nusrat Ali Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1513.00 INR. It belongs on the Diary · Driftdock book and is not reused by another application.',
                'witness_name' => 'Nusrat Ali Driftdock',
                'public_flag' => true,
                'diary_note' => 'Wholesale Catalog diary 3 · Nusrat Ali Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1513.00 INR. It belongs on the Diary · Driftdock book and is not reused by another application.'
            ]
        );
        WholesaleCatalogDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Catalog diary 4 · Tariq Akter Driftdock · Driftdock'],
            [
                'owner_name' => 'Wholesale Catalog diary 4 · Tariq Akter Driftdock · Driftdock',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Wholesale Catalog diary 4 · Tariq Akter Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1537.00 INR. It belongs on the Diary · Driftdock book and is not reused by another application.',
                'witness_name' => 'Tariq Akter Driftdock',
                'public_flag' => false,
                'diary_note' => 'Wholesale Catalog diary 4 · Tariq Akter Driftdock · Driftdock is a wholesale row for Driftdock in Mumbai, India. The amount on this row is 1537.00 INR. It belongs on the Diary · Driftdock book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-catalog-open'],
            [
                'title' => 'How Driftdock opens Wholesale Catalog',
                'excerpt' => 'Mumbai is where Driftdock put Wholesale Catalog. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Driftdock in Mumbai runs Wholesale Catalog from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-catalog-monday'],
            [
                'title' => 'Wholesale Catalog Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Catalog, then Money · Driftdock, then Diary · Driftdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
