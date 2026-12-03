<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ContentCalendarAgencyRecord;
use App\Models\ContentCalendarAgencyParty;
use App\Models\ContentCalendarAgencyCash;
use App\Models\ContentCalendarAgencyCrew;
use App\Models\ContentCalendarAgencySupply;
use App\Models\ContentCalendarAgencyDiary;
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
                'name' => 'Atlasfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000655',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@content-calendar-agency.test'],
            [
                'name' => 'Mateo Duarte Atlasfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000006551',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@content-calendar-agency.test'],
            [
                'name' => 'Sofia Cunha Atlasfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000006552',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Atlasfield',
            'legal_name' => 'Atlasfield Content Calendar Agency',
            'tagline' => 'Content Calendar Agency in Buenos Aires',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '755 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000655',
            'company_email' => 'hello@content-calendar-agency.test',
            'whatsapp' => '5400000655',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'ATLA-0655',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ContentCalendarAgencyRecord::query()->updateOrCreate(
            ['matter_code' => 'Content Calendar Agency record 1 · Mateo Duarte Atlasfield · Atlasfield'],
            [
                'matter_code' => 'Content Calendar Agency record 1 · Mateo Duarte Atlasfield · Atlasfield',
                'opened_on' => '2026-12-08',
                'hours_logged' => 2885.00,
                'billable' => true,
                'location_name' => 'Mateo Duarte Atlasfield',
                'sequence_no' => 27
            ]
        );
        ContentCalendarAgencyRecord::query()->updateOrCreate(
            ['matter_code' => 'Content Calendar Agency record 2 · Sofia Cunha Atlasfield · Atlasfield'],
            [
                'matter_code' => 'Content Calendar Agency record 2 · Sofia Cunha Atlasfield · Atlasfield',
                'opened_on' => '2026-12-09',
                'hours_logged' => 2909.00,
                'billable' => false,
                'location_name' => 'Sofia Cunha Atlasfield',
                'sequence_no' => 32
            ]
        );
        ContentCalendarAgencyRecord::query()->updateOrCreate(
            ['matter_code' => 'Content Calendar Agency record 3 · Camila Duarte Atlasfield · Atlasfield'],
            [
                'matter_code' => 'Content Calendar Agency record 3 · Camila Duarte Atlasfield · Atlasfield',
                'opened_on' => '2026-12-10',
                'hours_logged' => 2933.00,
                'billable' => true,
                'location_name' => 'Camila Duarte Atlasfield',
                'sequence_no' => 37
            ]
        );
        ContentCalendarAgencyRecord::query()->updateOrCreate(
            ['matter_code' => 'Content Calendar Agency record 4 · Andre Cunha Atlasfield · Atlasfield'],
            [
                'matter_code' => 'Content Calendar Agency record 4 · Andre Cunha Atlasfield · Atlasfield',
                'opened_on' => '2026-12-11',
                'hours_logged' => 2957.00,
                'billable' => false,
                'location_name' => 'Andre Cunha Atlasfield',
                'sequence_no' => 42
            ]
        );
        ContentCalendarAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Content Calendar Agency party 1 · Lucia Duarte Atlasfield · Atlasfield'],
            [
                'account_name' => 'Content Calendar Agency party 1 · Lucia Duarte Atlasfield · Atlasfield',
                'contact_name' => 'Lucia Duarte Atlasfield',
                'owner_name' => 'Lucia Duarte Atlasfield',
                'due_on' => '2026-12-08',
                'location_name' => 'Lucia Duarte Atlasfield',
                'renewal_on' => '2026-12-08'
            ]
        );
        ContentCalendarAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Content Calendar Agency party 2 · Diego Cunha Atlasfield · Atlasfield'],
            [
                'account_name' => 'Content Calendar Agency party 2 · Diego Cunha Atlasfield · Atlasfield',
                'contact_name' => 'Diego Cunha Atlasfield',
                'owner_name' => 'Diego Cunha Atlasfield',
                'due_on' => '2026-12-09',
                'location_name' => 'Diego Cunha Atlasfield',
                'renewal_on' => '2026-12-09'
            ]
        );
        ContentCalendarAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Content Calendar Agency party 3 · Valentina Duarte Atlasfield · Atlasfield'],
            [
                'account_name' => 'Content Calendar Agency party 3 · Valentina Duarte Atlasfield · Atlasfield',
                'contact_name' => 'Valentina Duarte Atlasfield',
                'owner_name' => 'Valentina Duarte Atlasfield',
                'due_on' => '2026-12-10',
                'location_name' => 'Valentina Duarte Atlasfield',
                'renewal_on' => '2026-12-10'
            ]
        );
        ContentCalendarAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Content Calendar Agency party 4 · Noah Cunha Atlasfield · Atlasfield'],
            [
                'account_name' => 'Content Calendar Agency party 4 · Noah Cunha Atlasfield · Atlasfield',
                'contact_name' => 'Noah Cunha Atlasfield',
                'owner_name' => 'Noah Cunha Atlasfield',
                'due_on' => '2026-12-11',
                'location_name' => 'Noah Cunha Atlasfield',
                'renewal_on' => '2026-12-11'
            ]
        );
        ContentCalendarAgencyCash::query()->updateOrCreate(
            ['payer_name' => 'Content Calendar Agency cash 1 · Isabella Duarte Atlasfield · Atlasfield'],
            [
                'payer_name' => 'Content Calendar Agency cash 1 · Isabella Duarte Atlasfield · Atlasfield',
                'issued_on' => '2026-12-08',
                'net_amount' => 2907.00,
                'chase_on' => '2026-12-08',
                'currency_code' => 'Buenos Aires Currency 1',
                'late_fee' => 2907.00
            ]
        );
        ContentCalendarAgencyCash::query()->updateOrCreate(
            ['payer_name' => 'Content Calendar Agency cash 2 · Leo Cunha Atlasfield · Atlasfield'],
            [
                'payer_name' => 'Content Calendar Agency cash 2 · Leo Cunha Atlasfield · Atlasfield',
                'issued_on' => '2026-12-09',
                'net_amount' => 2931.00,
                'chase_on' => '2026-12-09',
                'currency_code' => 'Buenos Aires Currency 2',
                'late_fee' => 2931.00
            ]
        );
        ContentCalendarAgencyCash::query()->updateOrCreate(
            ['payer_name' => 'Content Calendar Agency cash 3 · Maya Duarte Atlasfield · Atlasfield'],
            [
                'payer_name' => 'Content Calendar Agency cash 3 · Maya Duarte Atlasfield · Atlasfield',
                'issued_on' => '2026-12-10',
                'net_amount' => 2955.00,
                'chase_on' => '2026-12-10',
                'currency_code' => 'Buenos Aires Currency 3',
                'late_fee' => 2955.00
            ]
        );
        ContentCalendarAgencyCash::query()->updateOrCreate(
            ['payer_name' => 'Content Calendar Agency cash 4 · Owen Cunha Atlasfield · Atlasfield'],
            [
                'payer_name' => 'Content Calendar Agency cash 4 · Owen Cunha Atlasfield · Atlasfield',
                'issued_on' => '2026-12-11',
                'net_amount' => 2979.00,
                'chase_on' => '2026-12-11',
                'currency_code' => 'Buenos Aires Currency 4',
                'late_fee' => 2979.00
            ]
        );
        ContentCalendarAgencyCrew::query()->updateOrCreate(
            ['role_title' => 'Content Calendar Agency crew 1 · Mateo Duarte Atlasfield · Atlasfield'],
            [
                'role_title' => 'Content Calendar Agency crew 1 · Mateo Duarte Atlasfield · Atlasfield',
                'shift_name' => 'open',
                'hired_on' => '2026-12-08',
                'overtime_ok' => true,
                'emergency_name' => 'Mateo Duarte Atlasfield',
                'language_name' => 'Mateo Duarte Atlasfield'
            ]
        );
        ContentCalendarAgencyCrew::query()->updateOrCreate(
            ['role_title' => 'Content Calendar Agency crew 2 · Sofia Cunha Atlasfield · Atlasfield'],
            [
                'role_title' => 'Content Calendar Agency crew 2 · Sofia Cunha Atlasfield · Atlasfield',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-09',
                'overtime_ok' => false,
                'emergency_name' => 'Sofia Cunha Atlasfield',
                'language_name' => 'Sofia Cunha Atlasfield'
            ]
        );
        ContentCalendarAgencyCrew::query()->updateOrCreate(
            ['role_title' => 'Content Calendar Agency crew 3 · Camila Duarte Atlasfield · Atlasfield'],
            [
                'role_title' => 'Content Calendar Agency crew 3 · Camila Duarte Atlasfield · Atlasfield',
                'shift_name' => 'close',
                'hired_on' => '2026-12-10',
                'overtime_ok' => true,
                'emergency_name' => 'Camila Duarte Atlasfield',
                'language_name' => 'Camila Duarte Atlasfield'
            ]
        );
        ContentCalendarAgencyCrew::query()->updateOrCreate(
            ['role_title' => 'Content Calendar Agency crew 4 · Andre Cunha Atlasfield · Atlasfield'],
            [
                'role_title' => 'Content Calendar Agency crew 4 · Andre Cunha Atlasfield · Atlasfield',
                'shift_name' => 'night',
                'hired_on' => '2026-12-11',
                'overtime_ok' => false,
                'emergency_name' => 'Andre Cunha Atlasfield',
                'language_name' => 'Andre Cunha Atlasfield'
            ]
        );
        ContentCalendarAgencySupply::query()->updateOrCreate(
            ['item_name' => 'Content Calendar Agency supply 1 · Lucia Duarte Atlasfield · Atlasfield'],
            [
                'item_name' => 'Content Calendar Agency supply 1 · Lucia Duarte Atlasfield · Atlasfield',
                'sku_code' => 'Buenos Aires Supplier SKU 1',
                'preferred' => true,
                'contract_until' => '2026-12-08',
                'warehouse_name' => 'Lucia Duarte Atlasfield',
                'currency_code' => 'Buenos Aires Currency 1'
            ]
        );
        ContentCalendarAgencySupply::query()->updateOrCreate(
            ['item_name' => 'Content Calendar Agency supply 2 · Diego Cunha Atlasfield · Atlasfield'],
            [
                'item_name' => 'Content Calendar Agency supply 2 · Diego Cunha Atlasfield · Atlasfield',
                'sku_code' => 'Buenos Aires Supplier SKU 2',
                'preferred' => false,
                'contract_until' => '2026-12-09',
                'warehouse_name' => 'Diego Cunha Atlasfield',
                'currency_code' => 'Buenos Aires Currency 2'
            ]
        );
        ContentCalendarAgencySupply::query()->updateOrCreate(
            ['item_name' => 'Content Calendar Agency supply 3 · Valentina Duarte Atlasfield · Atlasfield'],
            [
                'item_name' => 'Content Calendar Agency supply 3 · Valentina Duarte Atlasfield · Atlasfield',
                'sku_code' => 'Buenos Aires Supplier SKU 3',
                'preferred' => true,
                'contract_until' => '2026-12-10',
                'warehouse_name' => 'Valentina Duarte Atlasfield',
                'currency_code' => 'Buenos Aires Currency 3'
            ]
        );
        ContentCalendarAgencySupply::query()->updateOrCreate(
            ['item_name' => 'Content Calendar Agency supply 4 · Noah Cunha Atlasfield · Atlasfield'],
            [
                'item_name' => 'Content Calendar Agency supply 4 · Noah Cunha Atlasfield · Atlasfield',
                'sku_code' => 'Buenos Aires Supplier SKU 4',
                'preferred' => false,
                'contract_until' => '2026-12-11',
                'warehouse_name' => 'Noah Cunha Atlasfield',
                'currency_code' => 'Buenos Aires Currency 4'
            ]
        );
        ContentCalendarAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Content Calendar Agency diary 1 · Isabella Duarte Atlasfield · Atlasfield'],
            [
                'owner_name' => 'Content Calendar Agency diary 1 · Isabella Duarte Atlasfield · Atlasfield',
                'location_name' => 'Isabella Duarte Atlasfield',
                'closed_flag' => true,
                'entry_body' => 'Content Calendar Agency diary 1 · Isabella Duarte Atlasfield · Atlasfield is a professional services row for Atlasfield in Buenos Aires, Argentina. The amount on this row is 2940.00 ARS. It belongs on the Diary · Atlasfield book and is not reused by another application.',
                'attachment_ref' => 'Buenos Aires File reference 1',
                'happened_on' => '2026-12-08'
            ]
        );
        ContentCalendarAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Content Calendar Agency diary 2 · Leo Cunha Atlasfield · Atlasfield'],
            [
                'owner_name' => 'Content Calendar Agency diary 2 · Leo Cunha Atlasfield · Atlasfield',
                'location_name' => 'Leo Cunha Atlasfield',
                'closed_flag' => false,
                'entry_body' => 'Content Calendar Agency diary 2 · Leo Cunha Atlasfield · Atlasfield is a professional services row for Atlasfield in Buenos Aires, Argentina. The amount on this row is 2964.00 ARS. It belongs on the Diary · Atlasfield book and is not reused by another application.',
                'attachment_ref' => 'Buenos Aires File reference 2',
                'happened_on' => '2026-12-09'
            ]
        );
        ContentCalendarAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Content Calendar Agency diary 3 · Maya Duarte Atlasfield · Atlasfield'],
            [
                'owner_name' => 'Content Calendar Agency diary 3 · Maya Duarte Atlasfield · Atlasfield',
                'location_name' => 'Maya Duarte Atlasfield',
                'closed_flag' => true,
                'entry_body' => 'Content Calendar Agency diary 3 · Maya Duarte Atlasfield · Atlasfield is a professional services row for Atlasfield in Buenos Aires, Argentina. The amount on this row is 2988.00 ARS. It belongs on the Diary · Atlasfield book and is not reused by another application.',
                'attachment_ref' => 'Buenos Aires File reference 3',
                'happened_on' => '2026-12-10'
            ]
        );
        ContentCalendarAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Content Calendar Agency diary 4 · Owen Cunha Atlasfield · Atlasfield'],
            [
                'owner_name' => 'Content Calendar Agency diary 4 · Owen Cunha Atlasfield · Atlasfield',
                'location_name' => 'Owen Cunha Atlasfield',
                'closed_flag' => false,
                'entry_body' => 'Content Calendar Agency diary 4 · Owen Cunha Atlasfield · Atlasfield is a professional services row for Atlasfield in Buenos Aires, Argentina. The amount on this row is 3012.00 ARS. It belongs on the Diary · Atlasfield book and is not reused by another application.',
                'attachment_ref' => 'Buenos Aires File reference 4',
                'happened_on' => '2026-12-11'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'content-calendar-agency-open'],
            [
                'title' => 'How Atlasfield opens Content Calendar Agency',
                'excerpt' => 'Atlasfield\'s Content Calendar Agency is the professional services record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Atlasfield in Buenos Aires runs Content Calendar Agency from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'content-calendar-agency-monday'],
            [
                'title' => 'Content Calendar Agency Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Content Calendar Agency, then Money · Atlasfield, then Diary · Atlasfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
