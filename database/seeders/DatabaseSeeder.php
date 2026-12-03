<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalonControlPanelRecord;
use App\Models\SalonControlPanelParty;
use App\Models\SalonControlPanelCash;
use App\Models\SalonControlPanelCrew;
use App\Models\SalonControlPanelSupply;
use App\Models\SalonControlPanelDiary;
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
                'name' => 'Fieldloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35100000708',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@salon-control-panel.test'],
            [
                'name' => 'Elena Lind Fieldloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+351000007081',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@salon-control-panel.test'],
            [
                'name' => 'Jonas Keller Fieldloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+351000007082',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldloft',
            'legal_name' => 'Fieldloft Salon Control Panel',
            'tagline' => 'Salon Control Panel in Lisbon',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Portugal',
            'city' => 'Lisbon',
            'currency' => 'EUR',
            'address' => '808 Avenida da Liberdade, Lisbon, Portugal',
            'timezone' => 'Europe/Lisbon',
            'locale' => 'pt_PT',
            'company_phone' => '+35100000708',
            'company_email' => 'hello@salon-control-panel.test',
            'whatsapp' => '35100000708',
            'service_area' => 'Lisbon, Portugal',
            'tax_name' => 'IVA',
            'tax_rate' => '23',
            'invoice_prefix' => 'FIEL-0708',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SalonControlPanelRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Control Panel record 1 · Elena Lind Fieldloft · Fieldloft'],
            [
                'service_name' => 'Salon Control Panel record 1 · Elena Lind Fieldloft · Fieldloft',
                'stylist_name' => 'Elena Lind Fieldloft',
                'retail_added' => true,
                'opened_on' => '2026-12-07',
                'condition_note' => 'Salon Control Panel record 1 · Elena Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3892.00 EUR. It belongs on the Salon Control Panel book and is not reused by another application.',
                'renewal_on' => '2026-12-07'
            ]
        );
        SalonControlPanelRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Control Panel record 2 · Jonas Keller Fieldloft · Fieldloft'],
            [
                'service_name' => 'Salon Control Panel record 2 · Jonas Keller Fieldloft · Fieldloft',
                'stylist_name' => 'Jonas Keller Fieldloft',
                'retail_added' => false,
                'opened_on' => '2026-12-08',
                'condition_note' => 'Salon Control Panel record 2 · Jonas Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3916.00 EUR. It belongs on the Salon Control Panel book and is not reused by another application.',
                'renewal_on' => '2026-12-08'
            ]
        );
        SalonControlPanelRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Control Panel record 3 · Ines Lind Fieldloft · Fieldloft'],
            [
                'service_name' => 'Salon Control Panel record 3 · Ines Lind Fieldloft · Fieldloft',
                'stylist_name' => 'Ines Lind Fieldloft',
                'retail_added' => true,
                'opened_on' => '2026-12-09',
                'condition_note' => 'Salon Control Panel record 3 · Ines Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3940.00 EUR. It belongs on the Salon Control Panel book and is not reused by another application.',
                'renewal_on' => '2026-12-09'
            ]
        );
        SalonControlPanelRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Control Panel record 4 · Hugo Keller Fieldloft · Fieldloft'],
            [
                'service_name' => 'Salon Control Panel record 4 · Hugo Keller Fieldloft · Fieldloft',
                'stylist_name' => 'Hugo Keller Fieldloft',
                'retail_added' => false,
                'opened_on' => '2026-12-10',
                'condition_note' => 'Salon Control Panel record 4 · Hugo Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3964.00 EUR. It belongs on the Salon Control Panel book and is not reused by another application.',
                'renewal_on' => '2026-12-10'
            ]
        );
        SalonControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Salon Control Panel party 1 · Greta Lind Fieldloft · Fieldloft'],
            [
                'account_name' => 'Salon Control Panel party 1 · Greta Lind Fieldloft · Fieldloft',
                'contact_name' => 'Greta Lind Fieldloft',
                'opened_on' => '2026-12-07',
                'channel_name' => 'Greta Lind Fieldloft',
                'money_amount' => 3903.00,
                'sequence_no' => 80
            ]
        );
        SalonControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Salon Control Panel party 2 · Luca Keller Fieldloft · Fieldloft'],
            [
                'account_name' => 'Salon Control Panel party 2 · Luca Keller Fieldloft · Fieldloft',
                'contact_name' => 'Luca Keller Fieldloft',
                'opened_on' => '2026-12-08',
                'channel_name' => 'Luca Keller Fieldloft',
                'money_amount' => 3927.00,
                'sequence_no' => 85
            ]
        );
        SalonControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Salon Control Panel party 3 · Freya Lind Fieldloft · Fieldloft'],
            [
                'account_name' => 'Salon Control Panel party 3 · Freya Lind Fieldloft · Fieldloft',
                'contact_name' => 'Freya Lind Fieldloft',
                'opened_on' => '2026-12-09',
                'channel_name' => 'Freya Lind Fieldloft',
                'money_amount' => 3951.00,
                'sequence_no' => 90
            ]
        );
        SalonControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Salon Control Panel party 4 · Mateo Keller Fieldloft · Fieldloft'],
            [
                'account_name' => 'Salon Control Panel party 4 · Mateo Keller Fieldloft · Fieldloft',
                'contact_name' => 'Mateo Keller Fieldloft',
                'opened_on' => '2026-12-10',
                'channel_name' => 'Mateo Keller Fieldloft',
                'money_amount' => 3975.00,
                'sequence_no' => 5
            ]
        );
        SalonControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Control Panel cash 1 · Clara Lind Fieldloft · Fieldloft'],
            [
                'payer_name' => 'Salon Control Panel cash 1 · Clara Lind Fieldloft · Fieldloft',
                'net_amount' => 3914.00,
                'tax_amount' => 3914.00,
                'method_name' => 'cash',
                'currency_code' => 'Lisbon Currency 1',
                'money_note' => 'Salon Control Panel cash 1 · Clara Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3914.00 EUR. It belongs on the Money · Fieldloft book and is not reused by another application.'
            ]
        );
        SalonControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Control Panel cash 2 · Soren Keller Fieldloft · Fieldloft'],
            [
                'payer_name' => 'Salon Control Panel cash 2 · Soren Keller Fieldloft · Fieldloft',
                'net_amount' => 3938.00,
                'tax_amount' => 3938.00,
                'method_name' => 'card',
                'currency_code' => 'Lisbon Currency 2',
                'money_note' => 'Salon Control Panel cash 2 · Soren Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3938.00 EUR. It belongs on the Money · Fieldloft book and is not reused by another application.'
            ]
        );
        SalonControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Control Panel cash 3 · Petra Lind Fieldloft · Fieldloft'],
            [
                'payer_name' => 'Salon Control Panel cash 3 · Petra Lind Fieldloft · Fieldloft',
                'net_amount' => 3962.00,
                'tax_amount' => 3962.00,
                'method_name' => 'transfer',
                'currency_code' => 'Lisbon Currency 3',
                'money_note' => 'Salon Control Panel cash 3 · Petra Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3962.00 EUR. It belongs on the Money · Fieldloft book and is not reused by another application.'
            ]
        );
        SalonControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Control Panel cash 4 · Nolan Keller Fieldloft · Fieldloft'],
            [
                'payer_name' => 'Salon Control Panel cash 4 · Nolan Keller Fieldloft · Fieldloft',
                'net_amount' => 3986.00,
                'tax_amount' => 3986.00,
                'method_name' => 'credit',
                'currency_code' => 'Lisbon Currency 4',
                'money_note' => 'Salon Control Panel cash 4 · Nolan Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3986.00 EUR. It belongs on the Money · Fieldloft book and is not reused by another application.'
            ]
        );
        SalonControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Control Panel crew 1 · Elena Lind Fieldloft · Fieldloft'],
            [
                'role_title' => 'Salon Control Panel crew 1 · Elena Lind Fieldloft · Fieldloft',
                'phone_no' => 'Lisbon Phone 1',
                'hours_week' => 80,
                'review_on' => '2026-12-07',
                'crew_note' => 'Salon Control Panel crew 1 · Elena Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3925.00 EUR. It belongs on the Crew · Lisbon book and is not reused by another application.',
                'emergency_name' => 'Elena Lind Fieldloft'
            ]
        );
        SalonControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Control Panel crew 2 · Jonas Keller Fieldloft · Fieldloft'],
            [
                'role_title' => 'Salon Control Panel crew 2 · Jonas Keller Fieldloft · Fieldloft',
                'phone_no' => 'Lisbon Phone 2',
                'hours_week' => 85,
                'review_on' => '2026-12-08',
                'crew_note' => 'Salon Control Panel crew 2 · Jonas Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3949.00 EUR. It belongs on the Crew · Lisbon book and is not reused by another application.',
                'emergency_name' => 'Jonas Keller Fieldloft'
            ]
        );
        SalonControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Control Panel crew 3 · Ines Lind Fieldloft · Fieldloft'],
            [
                'role_title' => 'Salon Control Panel crew 3 · Ines Lind Fieldloft · Fieldloft',
                'phone_no' => 'Lisbon Phone 3',
                'hours_week' => 90,
                'review_on' => '2026-12-09',
                'crew_note' => 'Salon Control Panel crew 3 · Ines Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3973.00 EUR. It belongs on the Crew · Lisbon book and is not reused by another application.',
                'emergency_name' => 'Ines Lind Fieldloft'
            ]
        );
        SalonControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Control Panel crew 4 · Hugo Keller Fieldloft · Fieldloft'],
            [
                'role_title' => 'Salon Control Panel crew 4 · Hugo Keller Fieldloft · Fieldloft',
                'phone_no' => 'Lisbon Phone 4',
                'hours_week' => 5,
                'review_on' => '2026-12-10',
                'crew_note' => 'Salon Control Panel crew 4 · Hugo Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3997.00 EUR. It belongs on the Crew · Lisbon book and is not reused by another application.',
                'emergency_name' => 'Hugo Keller Fieldloft'
            ]
        );
        SalonControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Control Panel supply 1 · Greta Lind Fieldloft · Fieldloft'],
            [
                'item_name' => 'Salon Control Panel supply 1 · Greta Lind Fieldloft · Fieldloft',
                'last_cost' => 3936.00,
                'contract_until' => '2026-12-07',
                'warehouse_name' => 'Greta Lind Fieldloft',
                'supply_note' => 'Salon Control Panel supply 1 · Greta Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3936.00 EUR. It belongs on the Suppliers · Salon Control Panel book and is not reused by another application.',
                'currency_code' => 'Lisbon Currency 1'
            ]
        );
        SalonControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Control Panel supply 2 · Luca Keller Fieldloft · Fieldloft'],
            [
                'item_name' => 'Salon Control Panel supply 2 · Luca Keller Fieldloft · Fieldloft',
                'last_cost' => 3960.00,
                'contract_until' => '2026-12-08',
                'warehouse_name' => 'Luca Keller Fieldloft',
                'supply_note' => 'Salon Control Panel supply 2 · Luca Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3960.00 EUR. It belongs on the Suppliers · Salon Control Panel book and is not reused by another application.',
                'currency_code' => 'Lisbon Currency 2'
            ]
        );
        SalonControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Control Panel supply 3 · Freya Lind Fieldloft · Fieldloft'],
            [
                'item_name' => 'Salon Control Panel supply 3 · Freya Lind Fieldloft · Fieldloft',
                'last_cost' => 3984.00,
                'contract_until' => '2026-12-09',
                'warehouse_name' => 'Freya Lind Fieldloft',
                'supply_note' => 'Salon Control Panel supply 3 · Freya Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3984.00 EUR. It belongs on the Suppliers · Salon Control Panel book and is not reused by another application.',
                'currency_code' => 'Lisbon Currency 3'
            ]
        );
        SalonControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Control Panel supply 4 · Mateo Keller Fieldloft · Fieldloft'],
            [
                'item_name' => 'Salon Control Panel supply 4 · Mateo Keller Fieldloft · Fieldloft',
                'last_cost' => 4008.00,
                'contract_until' => '2026-12-10',
                'warehouse_name' => 'Mateo Keller Fieldloft',
                'supply_note' => 'Salon Control Panel supply 4 · Mateo Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 4008.00 EUR. It belongs on the Suppliers · Salon Control Panel book and is not reused by another application.',
                'currency_code' => 'Lisbon Currency 4'
            ]
        );
        SalonControlPanelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Salon Control Panel diary 1 · Clara Lind Fieldloft · Fieldloft'],
            [
                'attachment_ref' => 'Salon Control Panel diary 1 · Clara Lind Fieldloft · Fieldloft',
                'minutes_spent' => 80,
                'diary_note' => 'Salon Control Panel diary 1 · Clara Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3947.00 EUR. It belongs on the Diary · Fieldloft book and is not reused by another application.',
                'happened_on' => '2026-12-07',
                'follow_up_on' => '2026-12-07',
                'entry_body' => 'Salon Control Panel diary 1 · Clara Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3947.00 EUR. It belongs on the Diary · Fieldloft book and is not reused by another application.'
            ]
        );
        SalonControlPanelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Salon Control Panel diary 2 · Soren Keller Fieldloft · Fieldloft'],
            [
                'attachment_ref' => 'Salon Control Panel diary 2 · Soren Keller Fieldloft · Fieldloft',
                'minutes_spent' => 85,
                'diary_note' => 'Salon Control Panel diary 2 · Soren Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3971.00 EUR. It belongs on the Diary · Fieldloft book and is not reused by another application.',
                'happened_on' => '2026-12-08',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'Salon Control Panel diary 2 · Soren Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3971.00 EUR. It belongs on the Diary · Fieldloft book and is not reused by another application.'
            ]
        );
        SalonControlPanelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Salon Control Panel diary 3 · Petra Lind Fieldloft · Fieldloft'],
            [
                'attachment_ref' => 'Salon Control Panel diary 3 · Petra Lind Fieldloft · Fieldloft',
                'minutes_spent' => 90,
                'diary_note' => 'Salon Control Panel diary 3 · Petra Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3995.00 EUR. It belongs on the Diary · Fieldloft book and is not reused by another application.',
                'happened_on' => '2026-12-09',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'Salon Control Panel diary 3 · Petra Lind Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 3995.00 EUR. It belongs on the Diary · Fieldloft book and is not reused by another application.'
            ]
        );
        SalonControlPanelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Salon Control Panel diary 4 · Nolan Keller Fieldloft · Fieldloft'],
            [
                'attachment_ref' => 'Salon Control Panel diary 4 · Nolan Keller Fieldloft · Fieldloft',
                'minutes_spent' => 5,
                'diary_note' => 'Salon Control Panel diary 4 · Nolan Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 4019.00 EUR. It belongs on the Diary · Fieldloft book and is not reused by another application.',
                'happened_on' => '2026-12-10',
                'follow_up_on' => '2026-12-10',
                'entry_body' => 'Salon Control Panel diary 4 · Nolan Keller Fieldloft · Fieldloft is a salon and wellness row for Fieldloft in Lisbon, Portugal. The amount on this row is 4019.00 EUR. It belongs on the Diary · Fieldloft book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'salon-control-panel-open'],
            [
                'title' => 'How Fieldloft opens Salon Control Panel',
                'excerpt' => 'Salon Control Panel at Fieldloft is how a Lisbon salon opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Fieldloft in Lisbon runs Salon Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'salon-control-panel-monday'],
            [
                'title' => 'Salon Control Panel Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Salon Control Panel, then Money · Fieldloft, then Diary · Fieldloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
