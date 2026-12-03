<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GarageComplianceRecord;
use App\Models\GarageComplianceParty;
use App\Models\GarageComplianceCash;
use App\Models\GarageComplianceCrew;
use App\Models\GarageComplianceSupply;
use App\Models\GarageComplianceDiary;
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
                'name' => 'Ridgeloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5200000744',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@garage-compliance.test'],
            [
                'name' => 'Mateo Santos Ridgeloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+52000007441',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@garage-compliance.test'],
            [
                'name' => 'Sofia Oliveira Ridgeloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+52000007442',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgeloft',
            'legal_name' => 'Ridgeloft Garage Compliance',
            'tagline' => 'Garage Compliance in Mexico City',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Mexico',
            'city' => 'Mexico City',
            'currency' => 'MXN',
            'address' => '844 Avenida Reforma, Mexico City, Mexico',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es_MX',
            'company_phone' => '+5200000744',
            'company_email' => 'hello@garage-compliance.test',
            'whatsapp' => '5200000744',
            'service_area' => 'Mexico City, Mexico',
            'tax_name' => 'IVA',
            'tax_rate' => '16',
            'invoice_prefix' => 'RIDG-0744',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GarageComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Garage Compliance record 1 · Mateo Santos Ridgeloft · Ridgeloft'],
            [
                'control_name' => 'Garage Compliance record 1 · Mateo Santos Ridgeloft · Ridgeloft',
                'rule_ref' => 'Mexico City Rule reference 1',
                'finding_count' => 26,
                'reference_code' => 'Mexico City Reference 1',
                'quantity_count' => 26,
                'source_name' => 'Mateo Santos Ridgeloft'
            ]
        );
        GarageComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Garage Compliance record 2 · Sofia Oliveira Ridgeloft · Ridgeloft'],
            [
                'control_name' => 'Garage Compliance record 2 · Sofia Oliveira Ridgeloft · Ridgeloft',
                'rule_ref' => 'Mexico City Rule reference 2',
                'finding_count' => 31,
                'reference_code' => 'Mexico City Reference 2',
                'quantity_count' => 31,
                'source_name' => 'Sofia Oliveira Ridgeloft'
            ]
        );
        GarageComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Garage Compliance record 3 · Camila Santos Ridgeloft · Ridgeloft'],
            [
                'control_name' => 'Garage Compliance record 3 · Camila Santos Ridgeloft · Ridgeloft',
                'rule_ref' => 'Mexico City Rule reference 3',
                'finding_count' => 36,
                'reference_code' => 'Mexico City Reference 3',
                'quantity_count' => 36,
                'source_name' => 'Camila Santos Ridgeloft'
            ]
        );
        GarageComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Garage Compliance record 4 · Andre Oliveira Ridgeloft · Ridgeloft'],
            [
                'control_name' => 'Garage Compliance record 4 · Andre Oliveira Ridgeloft · Ridgeloft',
                'rule_ref' => 'Mexico City Rule reference 4',
                'finding_count' => 41,
                'reference_code' => 'Mexico City Reference 4',
                'quantity_count' => 41,
                'source_name' => 'Andre Oliveira Ridgeloft'
            ]
        );
        GarageComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Garage Compliance party 1 · Lucia Santos Ridgeloft · Ridgeloft'],
            [
                'account_name' => 'Garage Compliance party 1 · Lucia Santos Ridgeloft · Ridgeloft',
                'contact_name' => 'Lucia Santos Ridgeloft',
                'due_on' => '2026-12-16',
                'channel_name' => 'Lucia Santos Ridgeloft',
                'condition_note' => 'Garage Compliance party 1 · Lucia Santos Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4587.00 MXN. It belongs on the Accounts · Garage Compliance book and is not reused by another application.',
                'sequence_no' => 26
            ]
        );
        GarageComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Garage Compliance party 2 · Diego Oliveira Ridgeloft · Ridgeloft'],
            [
                'account_name' => 'Garage Compliance party 2 · Diego Oliveira Ridgeloft · Ridgeloft',
                'contact_name' => 'Diego Oliveira Ridgeloft',
                'due_on' => '2026-12-17',
                'channel_name' => 'Diego Oliveira Ridgeloft',
                'condition_note' => 'Garage Compliance party 2 · Diego Oliveira Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4611.00 MXN. It belongs on the Accounts · Garage Compliance book and is not reused by another application.',
                'sequence_no' => 31
            ]
        );
        GarageComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Garage Compliance party 3 · Valentina Santos Ridgeloft · Ridgeloft'],
            [
                'account_name' => 'Garage Compliance party 3 · Valentina Santos Ridgeloft · Ridgeloft',
                'contact_name' => 'Valentina Santos Ridgeloft',
                'due_on' => '2026-12-18',
                'channel_name' => 'Valentina Santos Ridgeloft',
                'condition_note' => 'Garage Compliance party 3 · Valentina Santos Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4635.00 MXN. It belongs on the Accounts · Garage Compliance book and is not reused by another application.',
                'sequence_no' => 36
            ]
        );
        GarageComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Garage Compliance party 4 · Noah Oliveira Ridgeloft · Ridgeloft'],
            [
                'account_name' => 'Garage Compliance party 4 · Noah Oliveira Ridgeloft · Ridgeloft',
                'contact_name' => 'Noah Oliveira Ridgeloft',
                'due_on' => '2026-12-19',
                'channel_name' => 'Noah Oliveira Ridgeloft',
                'condition_note' => 'Garage Compliance party 4 · Noah Oliveira Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4659.00 MXN. It belongs on the Accounts · Garage Compliance book and is not reused by another application.',
                'sequence_no' => 41
            ]
        );
        GarageComplianceCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Compliance cash 1 · Isabella Santos Ridgeloft · Ridgeloft'],
            [
                'payer_name' => 'Garage Compliance cash 1 · Isabella Santos Ridgeloft · Ridgeloft',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'reference_code' => 'Mexico City Reference 1',
                'receipt_sent' => true,
                'late_fee' => 4598.00
            ]
        );
        GarageComplianceCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Compliance cash 2 · Leo Oliveira Ridgeloft · Ridgeloft'],
            [
                'payer_name' => 'Garage Compliance cash 2 · Leo Oliveira Ridgeloft · Ridgeloft',
                'method_name' => 'card',
                'money_state' => 'sent',
                'reference_code' => 'Mexico City Reference 2',
                'receipt_sent' => false,
                'late_fee' => 4622.00
            ]
        );
        GarageComplianceCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Compliance cash 3 · Maya Santos Ridgeloft · Ridgeloft'],
            [
                'payer_name' => 'Garage Compliance cash 3 · Maya Santos Ridgeloft · Ridgeloft',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'reference_code' => 'Mexico City Reference 3',
                'receipt_sent' => true,
                'late_fee' => 4646.00
            ]
        );
        GarageComplianceCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Compliance cash 4 · Owen Oliveira Ridgeloft · Ridgeloft'],
            [
                'payer_name' => 'Garage Compliance cash 4 · Owen Oliveira Ridgeloft · Ridgeloft',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'reference_code' => 'Mexico City Reference 4',
                'receipt_sent' => false,
                'late_fee' => 4670.00
            ]
        );
        GarageComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Compliance crew 1 · Mateo Santos Ridgeloft · Ridgeloft'],
            [
                'phone_no' => 'Garage Compliance crew 1 · Mateo Santos Ridgeloft · Ridgeloft',
                'hired_on' => '2026-12-16',
                'active_crew' => true,
                'review_on' => '2026-12-16',
                'shift_name' => 'open',
                'hourly_rate' => 4609.00
            ]
        );
        GarageComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Compliance crew 2 · Sofia Oliveira Ridgeloft · Ridgeloft'],
            [
                'phone_no' => 'Garage Compliance crew 2 · Sofia Oliveira Ridgeloft · Ridgeloft',
                'hired_on' => '2026-12-17',
                'active_crew' => false,
                'review_on' => '2026-12-17',
                'shift_name' => 'mid',
                'hourly_rate' => 4633.00
            ]
        );
        GarageComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Compliance crew 3 · Camila Santos Ridgeloft · Ridgeloft'],
            [
                'phone_no' => 'Garage Compliance crew 3 · Camila Santos Ridgeloft · Ridgeloft',
                'hired_on' => '2026-12-18',
                'active_crew' => true,
                'review_on' => '2026-12-18',
                'shift_name' => 'close',
                'hourly_rate' => 4657.00
            ]
        );
        GarageComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Compliance crew 4 · Andre Oliveira Ridgeloft · Ridgeloft'],
            [
                'phone_no' => 'Garage Compliance crew 4 · Andre Oliveira Ridgeloft · Ridgeloft',
                'hired_on' => '2026-12-19',
                'active_crew' => false,
                'review_on' => '2026-12-19',
                'shift_name' => 'night',
                'hourly_rate' => 4681.00
            ]
        );
        GarageComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Compliance supply 1 · Lucia Santos Ridgeloft · Ridgeloft'],
            [
                'sku_code' => 'Garage Compliance supply 1 · Lucia Santos Ridgeloft · Ridgeloft',
                'pack_qty' => 26,
                'last_cost' => 4620.00,
                'min_order' => 26,
                'supply_note' => 'Garage Compliance supply 1 · Lucia Santos Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4620.00 MXN. It belongs on the Suppliers · Garage Compliance book and is not reused by another application.',
                'tax_number' => 'Mexico City Tax number 1'
            ]
        );
        GarageComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Compliance supply 2 · Diego Oliveira Ridgeloft · Ridgeloft'],
            [
                'sku_code' => 'Garage Compliance supply 2 · Diego Oliveira Ridgeloft · Ridgeloft',
                'pack_qty' => 31,
                'last_cost' => 4644.00,
                'min_order' => 31,
                'supply_note' => 'Garage Compliance supply 2 · Diego Oliveira Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4644.00 MXN. It belongs on the Suppliers · Garage Compliance book and is not reused by another application.',
                'tax_number' => 'Mexico City Tax number 2'
            ]
        );
        GarageComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Compliance supply 3 · Valentina Santos Ridgeloft · Ridgeloft'],
            [
                'sku_code' => 'Garage Compliance supply 3 · Valentina Santos Ridgeloft · Ridgeloft',
                'pack_qty' => 36,
                'last_cost' => 4668.00,
                'min_order' => 36,
                'supply_note' => 'Garage Compliance supply 3 · Valentina Santos Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4668.00 MXN. It belongs on the Suppliers · Garage Compliance book and is not reused by another application.',
                'tax_number' => 'Mexico City Tax number 3'
            ]
        );
        GarageComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Compliance supply 4 · Noah Oliveira Ridgeloft · Ridgeloft'],
            [
                'sku_code' => 'Garage Compliance supply 4 · Noah Oliveira Ridgeloft · Ridgeloft',
                'pack_qty' => 41,
                'last_cost' => 4692.00,
                'min_order' => 41,
                'supply_note' => 'Garage Compliance supply 4 · Noah Oliveira Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4692.00 MXN. It belongs on the Suppliers · Garage Compliance book and is not reused by another application.',
                'tax_number' => 'Mexico City Tax number 4'
            ]
        );
        GarageComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Compliance diary 1 · Isabella Santos Ridgeloft · Ridgeloft'],
            [
                'owner_name' => 'Garage Compliance diary 1 · Isabella Santos Ridgeloft · Ridgeloft',
                'follow_up_on' => '2026-12-16',
                'attachment_ref' => 'Mexico City File reference 1',
                'public_flag' => true,
                'diary_note' => 'Garage Compliance diary 1 · Isabella Santos Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4631.00 MXN. It belongs on the Diary · Ridgeloft book and is not reused by another application.',
                'happened_at' => '2026-12-16 08:15:00'
            ]
        );
        GarageComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Compliance diary 2 · Leo Oliveira Ridgeloft · Ridgeloft'],
            [
                'owner_name' => 'Garage Compliance diary 2 · Leo Oliveira Ridgeloft · Ridgeloft',
                'follow_up_on' => '2026-12-17',
                'attachment_ref' => 'Mexico City File reference 2',
                'public_flag' => false,
                'diary_note' => 'Garage Compliance diary 2 · Leo Oliveira Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4655.00 MXN. It belongs on the Diary · Ridgeloft book and is not reused by another application.',
                'happened_at' => '2026-12-17 09:15:00'
            ]
        );
        GarageComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Compliance diary 3 · Maya Santos Ridgeloft · Ridgeloft'],
            [
                'owner_name' => 'Garage Compliance diary 3 · Maya Santos Ridgeloft · Ridgeloft',
                'follow_up_on' => '2026-12-18',
                'attachment_ref' => 'Mexico City File reference 3',
                'public_flag' => true,
                'diary_note' => 'Garage Compliance diary 3 · Maya Santos Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4679.00 MXN. It belongs on the Diary · Ridgeloft book and is not reused by another application.',
                'happened_at' => '2026-12-18 10:15:00'
            ]
        );
        GarageComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Compliance diary 4 · Owen Oliveira Ridgeloft · Ridgeloft'],
            [
                'owner_name' => 'Garage Compliance diary 4 · Owen Oliveira Ridgeloft · Ridgeloft',
                'follow_up_on' => '2026-12-19',
                'attachment_ref' => 'Mexico City File reference 4',
                'public_flag' => false,
                'diary_note' => 'Garage Compliance diary 4 · Owen Oliveira Ridgeloft · Ridgeloft is a automotive row for Ridgeloft in Mexico City, Mexico. The amount on this row is 4703.00 MXN. It belongs on the Diary · Ridgeloft book and is not reused by another application.',
                'happened_at' => '2026-12-19 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'garage-compliance-open'],
            [
                'title' => 'How Ridgeloft opens Garage Compliance',
                'excerpt' => 'For automotive in Mexico City, Ridgeloft uses Garage Compliance instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Ridgeloft in Mexico City runs Garage Compliance from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'garage-compliance-monday'],
            [
                'title' => 'Garage Compliance Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Garage Compliance, then Money · Ridgeloft, then Diary · Ridgeloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
