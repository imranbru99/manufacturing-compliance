<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ManufacturingComplianceRecord;
use App\Models\ManufacturingComplianceParty;
use App\Models\ManufacturingComplianceCash;
use App\Models\ManufacturingComplianceCrew;
use App\Models\ManufacturingComplianceSupply;
use App\Models\ManufacturingComplianceDiary;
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
                'name' => 'Crownhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6200000179',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@manufacturing-compliance.test'],
            [
                'name' => 'Hana Wong Crownhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+62000001791',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@manufacturing-compliance.test'],
            [
                'name' => 'Kenji Chen Crownhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+62000001792',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crownhouse',
            'legal_name' => 'Crownhouse Manufacturing Compliance',
            'tagline' => 'Manufacturing Compliance in Jakarta',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Indonesia',
            'city' => 'Jakarta',
            'currency' => 'IDR',
            'address' => '279 Jalan Sudirman, Jakarta, Indonesia',
            'timezone' => 'Asia/Jakarta',
            'locale' => 'id_ID',
            'company_phone' => '+6200000179',
            'company_email' => 'hello@manufacturing-compliance.test',
            'whatsapp' => '6200000179',
            'service_area' => 'Jakarta, Indonesia',
            'tax_name' => 'PPN',
            'tax_rate' => '11',
            'invoice_prefix' => 'CROW-0179',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ManufacturingComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Manufacturing Compliance record 1 · Hana Wong Crownhouse · Crownhouse'],
            [
                'control_name' => 'Manufacturing Compliance record 1 · Hana Wong Crownhouse · Crownhouse',
                'rule_ref' => 'Jakarta Rule reference 1',
                'checked_on' => '2026-12-18',
                'qty_good' => 91,
                'reference_code' => 'Jakarta Reference 1',
                'window_start' => '2026-12-18 08:15:00'
            ]
        );
        ManufacturingComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Manufacturing Compliance record 2 · Kenji Chen Crownhouse · Crownhouse'],
            [
                'control_name' => 'Manufacturing Compliance record 2 · Kenji Chen Crownhouse · Crownhouse',
                'rule_ref' => 'Jakarta Rule reference 2',
                'checked_on' => '2026-12-19',
                'qty_good' => 6,
                'reference_code' => 'Jakarta Reference 2',
                'window_start' => '2026-12-19 09:15:00'
            ]
        );
        ManufacturingComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Manufacturing Compliance record 3 · Mei Wong Crownhouse · Crownhouse'],
            [
                'control_name' => 'Manufacturing Compliance record 3 · Mei Wong Crownhouse · Crownhouse',
                'rule_ref' => 'Jakarta Rule reference 3',
                'checked_on' => '2026-12-20',
                'qty_good' => 11,
                'reference_code' => 'Jakarta Reference 3',
                'window_start' => '2026-12-20 10:15:00'
            ]
        );
        ManufacturingComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Manufacturing Compliance record 4 · Sora Chen Crownhouse · Crownhouse'],
            [
                'control_name' => 'Manufacturing Compliance record 4 · Sora Chen Crownhouse · Crownhouse',
                'rule_ref' => 'Jakarta Rule reference 4',
                'checked_on' => '2026-12-21',
                'qty_good' => 16,
                'reference_code' => 'Jakarta Reference 4',
                'window_start' => '2026-12-21 11:15:00'
            ]
        );
        ManufacturingComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Compliance party 1 · Minh Wong Crownhouse · Crownhouse'],
            [
                'account_name' => 'Manufacturing Compliance party 1 · Minh Wong Crownhouse · Crownhouse',
                'contact_name' => 'Minh Wong Crownhouse',
                'city_name' => 'Minh Wong Crownhouse',
                'account_note' => 'Manufacturing Compliance party 1 · Minh Wong Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3452.00 IDR. It belongs on the Accounts · Manufacturing Compliance book and is not reused by another application.',
                'tax_amount' => 3452.00,
                'approved_flag' => true
            ]
        );
        ManufacturingComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Compliance party 2 · Aya Chen Crownhouse · Crownhouse'],
            [
                'account_name' => 'Manufacturing Compliance party 2 · Aya Chen Crownhouse · Crownhouse',
                'contact_name' => 'Aya Chen Crownhouse',
                'city_name' => 'Aya Chen Crownhouse',
                'account_note' => 'Manufacturing Compliance party 2 · Aya Chen Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3476.00 IDR. It belongs on the Accounts · Manufacturing Compliance book and is not reused by another application.',
                'tax_amount' => 3476.00,
                'approved_flag' => false
            ]
        );
        ManufacturingComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Compliance party 3 · Wei Wong Crownhouse · Crownhouse'],
            [
                'account_name' => 'Manufacturing Compliance party 3 · Wei Wong Crownhouse · Crownhouse',
                'contact_name' => 'Wei Wong Crownhouse',
                'city_name' => 'Wei Wong Crownhouse',
                'account_note' => 'Manufacturing Compliance party 3 · Wei Wong Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3500.00 IDR. It belongs on the Accounts · Manufacturing Compliance book and is not reused by another application.',
                'tax_amount' => 3500.00,
                'approved_flag' => true
            ]
        );
        ManufacturingComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Compliance party 4 · Haruto Chen Crownhouse · Crownhouse'],
            [
                'account_name' => 'Manufacturing Compliance party 4 · Haruto Chen Crownhouse · Crownhouse',
                'contact_name' => 'Haruto Chen Crownhouse',
                'city_name' => 'Haruto Chen Crownhouse',
                'account_note' => 'Manufacturing Compliance party 4 · Haruto Chen Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3524.00 IDR. It belongs on the Accounts · Manufacturing Compliance book and is not reused by another application.',
                'tax_amount' => 3524.00,
                'approved_flag' => false
            ]
        );
        ManufacturingComplianceCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Compliance cash 1 · Linh Wong Crownhouse · Crownhouse'],
            [
                'payer_name' => 'Manufacturing Compliance cash 1 · Linh Wong Crownhouse · Crownhouse',
                'issued_on' => '2026-12-18',
                'net_amount' => 3463.00,
                'paid_amount' => 3463.00,
                'reference_code' => 'Jakarta Reference 1',
                'money_note' => 'Manufacturing Compliance cash 1 · Linh Wong Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3463.00 IDR. It belongs on the Money · Crownhouse book and is not reused by another application.'
            ]
        );
        ManufacturingComplianceCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Compliance cash 2 · Jiwoo Chen Crownhouse · Crownhouse'],
            [
                'payer_name' => 'Manufacturing Compliance cash 2 · Jiwoo Chen Crownhouse · Crownhouse',
                'issued_on' => '2026-12-19',
                'net_amount' => 3487.00,
                'paid_amount' => 3487.00,
                'reference_code' => 'Jakarta Reference 2',
                'money_note' => 'Manufacturing Compliance cash 2 · Jiwoo Chen Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3487.00 IDR. It belongs on the Money · Crownhouse book and is not reused by another application.'
            ]
        );
        ManufacturingComplianceCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Compliance cash 3 · An Wong Crownhouse · Crownhouse'],
            [
                'payer_name' => 'Manufacturing Compliance cash 3 · An Wong Crownhouse · Crownhouse',
                'issued_on' => '2026-12-20',
                'net_amount' => 3511.00,
                'paid_amount' => 3511.00,
                'reference_code' => 'Jakarta Reference 3',
                'money_note' => 'Manufacturing Compliance cash 3 · An Wong Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3511.00 IDR. It belongs on the Money · Crownhouse book and is not reused by another application.'
            ]
        );
        ManufacturingComplianceCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Compliance cash 4 · Riku Chen Crownhouse · Crownhouse'],
            [
                'payer_name' => 'Manufacturing Compliance cash 4 · Riku Chen Crownhouse · Crownhouse',
                'issued_on' => '2026-12-21',
                'net_amount' => 3535.00,
                'paid_amount' => 3535.00,
                'reference_code' => 'Jakarta Reference 4',
                'money_note' => 'Manufacturing Compliance cash 4 · Riku Chen Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3535.00 IDR. It belongs on the Money · Crownhouse book and is not reused by another application.'
            ]
        );
        ManufacturingComplianceCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Compliance crew 1 · Hana Wong Crownhouse · Crownhouse'],
            [
                'role_title' => 'Manufacturing Compliance crew 1 · Hana Wong Crownhouse · Crownhouse',
                'shift_name' => 'open',
                'hired_on' => '2026-12-18',
                'hours_week' => 91,
                'badge_code' => 'Jakarta Badge 1',
                'emergency_name' => 'Hana Wong Crownhouse'
            ]
        );
        ManufacturingComplianceCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Compliance crew 2 · Kenji Chen Crownhouse · Crownhouse'],
            [
                'role_title' => 'Manufacturing Compliance crew 2 · Kenji Chen Crownhouse · Crownhouse',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-19',
                'hours_week' => 6,
                'badge_code' => 'Jakarta Badge 2',
                'emergency_name' => 'Kenji Chen Crownhouse'
            ]
        );
        ManufacturingComplianceCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Compliance crew 3 · Mei Wong Crownhouse · Crownhouse'],
            [
                'role_title' => 'Manufacturing Compliance crew 3 · Mei Wong Crownhouse · Crownhouse',
                'shift_name' => 'close',
                'hired_on' => '2026-12-20',
                'hours_week' => 11,
                'badge_code' => 'Jakarta Badge 3',
                'emergency_name' => 'Mei Wong Crownhouse'
            ]
        );
        ManufacturingComplianceCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Compliance crew 4 · Sora Chen Crownhouse · Crownhouse'],
            [
                'role_title' => 'Manufacturing Compliance crew 4 · Sora Chen Crownhouse · Crownhouse',
                'shift_name' => 'night',
                'hired_on' => '2026-12-21',
                'hours_week' => 16,
                'badge_code' => 'Jakarta Badge 4',
                'emergency_name' => 'Sora Chen Crownhouse'
            ]
        );
        ManufacturingComplianceSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Compliance supply 1 · Minh Wong Crownhouse · Crownhouse'],
            [
                'item_name' => 'Manufacturing Compliance supply 1 · Minh Wong Crownhouse · Crownhouse',
                'sku_code' => 'Jakarta Supplier SKU 1',
                'next_delivery' => '2026-12-18',
                'contact_name' => 'Minh Wong Crownhouse',
                'quality_ok' => true,
                'currency_code' => 'Jakarta Currency 1'
            ]
        );
        ManufacturingComplianceSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Compliance supply 2 · Aya Chen Crownhouse · Crownhouse'],
            [
                'item_name' => 'Manufacturing Compliance supply 2 · Aya Chen Crownhouse · Crownhouse',
                'sku_code' => 'Jakarta Supplier SKU 2',
                'next_delivery' => '2026-12-19',
                'contact_name' => 'Aya Chen Crownhouse',
                'quality_ok' => false,
                'currency_code' => 'Jakarta Currency 2'
            ]
        );
        ManufacturingComplianceSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Compliance supply 3 · Wei Wong Crownhouse · Crownhouse'],
            [
                'item_name' => 'Manufacturing Compliance supply 3 · Wei Wong Crownhouse · Crownhouse',
                'sku_code' => 'Jakarta Supplier SKU 3',
                'next_delivery' => '2026-12-20',
                'contact_name' => 'Wei Wong Crownhouse',
                'quality_ok' => true,
                'currency_code' => 'Jakarta Currency 3'
            ]
        );
        ManufacturingComplianceSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Compliance supply 4 · Haruto Chen Crownhouse · Crownhouse'],
            [
                'item_name' => 'Manufacturing Compliance supply 4 · Haruto Chen Crownhouse · Crownhouse',
                'sku_code' => 'Jakarta Supplier SKU 4',
                'next_delivery' => '2026-12-21',
                'contact_name' => 'Haruto Chen Crownhouse',
                'quality_ok' => false,
                'currency_code' => 'Jakarta Currency 4'
            ]
        );
        ManufacturingComplianceDiary::query()->updateOrCreate(
            ['next_step' => 'Manufacturing Compliance diary 1 · Linh Wong Crownhouse · Crownhouse'],
            [
                'next_step' => 'Manufacturing Compliance diary 1 · Linh Wong Crownhouse · Crownhouse',
                'diary_note' => 'Manufacturing Compliance diary 1 · Linh Wong Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3496.00 IDR. It belongs on the Diary · Crownhouse book and is not reused by another application.',
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 08:15:00',
                'severity' => 'info',
                'cost_impact' => 3496.00
            ]
        );
        ManufacturingComplianceDiary::query()->updateOrCreate(
            ['next_step' => 'Manufacturing Compliance diary 2 · Jiwoo Chen Crownhouse · Crownhouse'],
            [
                'next_step' => 'Manufacturing Compliance diary 2 · Jiwoo Chen Crownhouse · Crownhouse',
                'diary_note' => 'Manufacturing Compliance diary 2 · Jiwoo Chen Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3520.00 IDR. It belongs on the Diary · Crownhouse book and is not reused by another application.',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 09:15:00',
                'severity' => 'watch',
                'cost_impact' => 3520.00
            ]
        );
        ManufacturingComplianceDiary::query()->updateOrCreate(
            ['next_step' => 'Manufacturing Compliance diary 3 · An Wong Crownhouse · Crownhouse'],
            [
                'next_step' => 'Manufacturing Compliance diary 3 · An Wong Crownhouse · Crownhouse',
                'diary_note' => 'Manufacturing Compliance diary 3 · An Wong Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3544.00 IDR. It belongs on the Diary · Crownhouse book and is not reused by another application.',
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 10:15:00',
                'severity' => 'act',
                'cost_impact' => 3544.00
            ]
        );
        ManufacturingComplianceDiary::query()->updateOrCreate(
            ['next_step' => 'Manufacturing Compliance diary 4 · Riku Chen Crownhouse · Crownhouse'],
            [
                'next_step' => 'Manufacturing Compliance diary 4 · Riku Chen Crownhouse · Crownhouse',
                'diary_note' => 'Manufacturing Compliance diary 4 · Riku Chen Crownhouse · Crownhouse is a manufacturing row for Crownhouse in Jakarta, Indonesia. The amount on this row is 3568.00 IDR. It belongs on the Diary · Crownhouse book and is not reused by another application.',
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 11:15:00',
                'severity' => 'stop',
                'cost_impact' => 3568.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'manufacturing-compliance-open'],
            [
                'title' => 'How Crownhouse opens Manufacturing Compliance',
                'excerpt' => 'Crownhouse keeps Manufacturing Compliance on one screen so a manufacturing team in Jakarta can see jobs, stock, and cash together.',
                'body' => 'Crownhouse in Jakarta runs Manufacturing Compliance from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'manufacturing-compliance-monday'],
            [
                'title' => 'Manufacturing Compliance Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Manufacturing Compliance, then Money · Crownhouse, then Diary · Crownhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
