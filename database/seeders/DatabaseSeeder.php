<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicAnalyticsRecord;
use App\Models\ClinicAnalyticsParty;
use App\Models\ClinicAnalyticsCash;
use App\Models\ClinicAnalyticsCrew;
use App\Models\ClinicAnalyticsSupply;
use App\Models\ClinicAnalyticsDiary;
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
                'name' => 'Vividyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000298',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-analytics.test'],
            [
                'name' => 'Elena Lind Vividyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000002981',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-analytics.test'],
            [
                'name' => 'Jonas Keller Vividyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000002982',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividyard',
            'legal_name' => 'Vividyard Clinic Analytics',
            'tagline' => 'Clinic Analytics in Oslo',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '398 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000298',
            'company_email' => 'hello@clinic-analytics.test',
            'whatsapp' => '4700000298',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'VIVI-0298',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicAnalyticsRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Analytics record 1 · Elena Lind Vividyard · Vividyard'],
            [
                'chart_no' => 'Clinic Analytics record 1 · Elena Lind Vividyard · Vividyard',
                'clinician_name' => 'Elena Lind Vividyard',
                'fee_amount' => 902.00,
                'reference_code' => 'Oslo Reference 1',
                'quantity_count' => 30,
                'handler_name' => 'Elena Lind Vividyard'
            ]
        );
        ClinicAnalyticsRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Analytics record 2 · Jonas Keller Vividyard · Vividyard'],
            [
                'chart_no' => 'Clinic Analytics record 2 · Jonas Keller Vividyard · Vividyard',
                'clinician_name' => 'Jonas Keller Vividyard',
                'fee_amount' => 926.00,
                'reference_code' => 'Oslo Reference 2',
                'quantity_count' => 35,
                'handler_name' => 'Jonas Keller Vividyard'
            ]
        );
        ClinicAnalyticsRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Analytics record 3 · Ines Lind Vividyard · Vividyard'],
            [
                'chart_no' => 'Clinic Analytics record 3 · Ines Lind Vividyard · Vividyard',
                'clinician_name' => 'Ines Lind Vividyard',
                'fee_amount' => 950.00,
                'reference_code' => 'Oslo Reference 3',
                'quantity_count' => 40,
                'handler_name' => 'Ines Lind Vividyard'
            ]
        );
        ClinicAnalyticsRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Analytics record 4 · Hugo Keller Vividyard · Vividyard'],
            [
                'chart_no' => 'Clinic Analytics record 4 · Hugo Keller Vividyard · Vividyard',
                'clinician_name' => 'Hugo Keller Vividyard',
                'fee_amount' => 974.00,
                'reference_code' => 'Oslo Reference 4',
                'quantity_count' => 45,
                'handler_name' => 'Hugo Keller Vividyard'
            ]
        );
        ClinicAnalyticsParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Analytics party 1 · Greta Lind Vividyard · Vividyard'],
            [
                'patient_name' => 'Clinic Analytics party 1 · Greta Lind Vividyard · Vividyard',
                'chart_no' => 'Oslo Chart 1',
                'visit_count' => 30,
                'balance_due' => 913.00,
                'since_on' => '2026-12-02',
                'external_ref' => 'Oslo External reference 1'
            ]
        );
        ClinicAnalyticsParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Analytics party 2 · Luca Keller Vividyard · Vividyard'],
            [
                'patient_name' => 'Clinic Analytics party 2 · Luca Keller Vividyard · Vividyard',
                'chart_no' => 'Oslo Chart 2',
                'visit_count' => 35,
                'balance_due' => 937.00,
                'since_on' => '2026-12-03',
                'external_ref' => 'Oslo External reference 2'
            ]
        );
        ClinicAnalyticsParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Analytics party 3 · Freya Lind Vividyard · Vividyard'],
            [
                'patient_name' => 'Clinic Analytics party 3 · Freya Lind Vividyard · Vividyard',
                'chart_no' => 'Oslo Chart 3',
                'visit_count' => 40,
                'balance_due' => 961.00,
                'since_on' => '2026-12-04',
                'external_ref' => 'Oslo External reference 3'
            ]
        );
        ClinicAnalyticsParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Analytics party 4 · Mateo Keller Vividyard · Vividyard'],
            [
                'patient_name' => 'Clinic Analytics party 4 · Mateo Keller Vividyard · Vividyard',
                'chart_no' => 'Oslo Chart 4',
                'visit_count' => 45,
                'balance_due' => 985.00,
                'since_on' => '2026-12-05',
                'external_ref' => 'Oslo External reference 4'
            ]
        );
        ClinicAnalyticsCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Analytics cash 1 · Clara Lind Vividyard · Vividyard'],
            [
                'reference_code' => 'Clinic Analytics cash 1 · Clara Lind Vividyard · Vividyard',
                'chase_on' => '2026-12-02',
                'issued_on' => '2026-12-02',
                'due_on' => '2026-12-02',
                'paid_amount' => 924.00,
                'money_state' => 'draft'
            ]
        );
        ClinicAnalyticsCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Analytics cash 2 · Soren Keller Vividyard · Vividyard'],
            [
                'reference_code' => 'Clinic Analytics cash 2 · Soren Keller Vividyard · Vividyard',
                'chase_on' => '2026-12-03',
                'issued_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'paid_amount' => 948.00,
                'money_state' => 'sent'
            ]
        );
        ClinicAnalyticsCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Analytics cash 3 · Petra Lind Vividyard · Vividyard'],
            [
                'reference_code' => 'Clinic Analytics cash 3 · Petra Lind Vividyard · Vividyard',
                'chase_on' => '2026-12-04',
                'issued_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'paid_amount' => 972.00,
                'money_state' => 'partial'
            ]
        );
        ClinicAnalyticsCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Analytics cash 4 · Nolan Keller Vividyard · Vividyard'],
            [
                'reference_code' => 'Clinic Analytics cash 4 · Nolan Keller Vividyard · Vividyard',
                'chase_on' => '2026-12-05',
                'issued_on' => '2026-12-05',
                'due_on' => '2026-12-05',
                'paid_amount' => 996.00,
                'money_state' => 'paid'
            ]
        );
        ClinicAnalyticsCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Analytics crew 1 · Elena Lind Vividyard · Vividyard'],
            [
                'station_name' => 'Clinic Analytics crew 1 · Elena Lind Vividyard · Vividyard',
                'skill_name' => 'Elena Lind Vividyard',
                'crew_note' => 'Clinic Analytics crew 1 · Elena Lind Vividyard · Vividyard is a healthcare row for Vividyard in Oslo, Norway. The amount on this row is 935.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'emergency_name' => 'Elena Lind Vividyard',
                'shift_name' => 'open',
                'hourly_rate' => 935.00
            ]
        );
        ClinicAnalyticsCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Analytics crew 2 · Jonas Keller Vividyard · Vividyard'],
            [
                'station_name' => 'Clinic Analytics crew 2 · Jonas Keller Vividyard · Vividyard',
                'skill_name' => 'Jonas Keller Vividyard',
                'crew_note' => 'Clinic Analytics crew 2 · Jonas Keller Vividyard · Vividyard is a healthcare row for Vividyard in Oslo, Norway. The amount on this row is 959.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'emergency_name' => 'Jonas Keller Vividyard',
                'shift_name' => 'mid',
                'hourly_rate' => 959.00
            ]
        );
        ClinicAnalyticsCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Analytics crew 3 · Ines Lind Vividyard · Vividyard'],
            [
                'station_name' => 'Clinic Analytics crew 3 · Ines Lind Vividyard · Vividyard',
                'skill_name' => 'Ines Lind Vividyard',
                'crew_note' => 'Clinic Analytics crew 3 · Ines Lind Vividyard · Vividyard is a healthcare row for Vividyard in Oslo, Norway. The amount on this row is 983.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'emergency_name' => 'Ines Lind Vividyard',
                'shift_name' => 'close',
                'hourly_rate' => 983.00
            ]
        );
        ClinicAnalyticsCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Analytics crew 4 · Hugo Keller Vividyard · Vividyard'],
            [
                'station_name' => 'Clinic Analytics crew 4 · Hugo Keller Vividyard · Vividyard',
                'skill_name' => 'Hugo Keller Vividyard',
                'crew_note' => 'Clinic Analytics crew 4 · Hugo Keller Vividyard · Vividyard is a healthcare row for Vividyard in Oslo, Norway. The amount on this row is 1007.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'emergency_name' => 'Hugo Keller Vividyard',
                'shift_name' => 'night',
                'hourly_rate' => 1007.00
            ]
        );
        ClinicAnalyticsSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Analytics supply 1 · Greta Lind Vividyard · Vividyard'],
            [
                'sku_code' => 'Clinic Analytics supply 1 · Greta Lind Vividyard · Vividyard',
                'last_cost' => 946.00,
                'lead_days' => 30,
                'contact_name' => 'Greta Lind Vividyard',
                'contract_until' => '2026-12-02',
                'tax_number' => 'Oslo Tax number 1'
            ]
        );
        ClinicAnalyticsSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Analytics supply 2 · Luca Keller Vividyard · Vividyard'],
            [
                'sku_code' => 'Clinic Analytics supply 2 · Luca Keller Vividyard · Vividyard',
                'last_cost' => 970.00,
                'lead_days' => 35,
                'contact_name' => 'Luca Keller Vividyard',
                'contract_until' => '2026-12-03',
                'tax_number' => 'Oslo Tax number 2'
            ]
        );
        ClinicAnalyticsSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Analytics supply 3 · Freya Lind Vividyard · Vividyard'],
            [
                'sku_code' => 'Clinic Analytics supply 3 · Freya Lind Vividyard · Vividyard',
                'last_cost' => 994.00,
                'lead_days' => 40,
                'contact_name' => 'Freya Lind Vividyard',
                'contract_until' => '2026-12-04',
                'tax_number' => 'Oslo Tax number 3'
            ]
        );
        ClinicAnalyticsSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Analytics supply 4 · Mateo Keller Vividyard · Vividyard'],
            [
                'sku_code' => 'Clinic Analytics supply 4 · Mateo Keller Vividyard · Vividyard',
                'last_cost' => 1018.00,
                'lead_days' => 45,
                'contact_name' => 'Mateo Keller Vividyard',
                'contract_until' => '2026-12-05',
                'tax_number' => 'Oslo Tax number 4'
            ]
        );
        ClinicAnalyticsDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Analytics diary 1 · Clara Lind Vividyard · Vividyard'],
            [
                'location_name' => 'Clinic Analytics diary 1 · Clara Lind Vividyard · Vividyard',
                'entry_body' => 'Clinic Analytics diary 1 · Clara Lind Vividyard · Vividyard is a healthcare row for Vividyard in Oslo, Norway. The amount on this row is 957.00 NOK. It belongs on the Diary · Vividyard book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Clara Lind Vividyard',
                'attachment_ref' => 'Oslo File reference 1',
                'happened_at' => '2026-12-02 08:15:00'
            ]
        );
        ClinicAnalyticsDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Analytics diary 2 · Soren Keller Vividyard · Vividyard'],
            [
                'location_name' => 'Clinic Analytics diary 2 · Soren Keller Vividyard · Vividyard',
                'entry_body' => 'Clinic Analytics diary 2 · Soren Keller Vividyard · Vividyard is a healthcare row for Vividyard in Oslo, Norway. The amount on this row is 981.00 NOK. It belongs on the Diary · Vividyard book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Soren Keller Vividyard',
                'attachment_ref' => 'Oslo File reference 2',
                'happened_at' => '2026-12-03 09:15:00'
            ]
        );
        ClinicAnalyticsDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Analytics diary 3 · Petra Lind Vividyard · Vividyard'],
            [
                'location_name' => 'Clinic Analytics diary 3 · Petra Lind Vividyard · Vividyard',
                'entry_body' => 'Clinic Analytics diary 3 · Petra Lind Vividyard · Vividyard is a healthcare row for Vividyard in Oslo, Norway. The amount on this row is 1005.00 NOK. It belongs on the Diary · Vividyard book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Petra Lind Vividyard',
                'attachment_ref' => 'Oslo File reference 3',
                'happened_at' => '2026-12-04 10:15:00'
            ]
        );
        ClinicAnalyticsDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Analytics diary 4 · Nolan Keller Vividyard · Vividyard'],
            [
                'location_name' => 'Clinic Analytics diary 4 · Nolan Keller Vividyard · Vividyard',
                'entry_body' => 'Clinic Analytics diary 4 · Nolan Keller Vividyard · Vividyard is a healthcare row for Vividyard in Oslo, Norway. The amount on this row is 1029.00 NOK. It belongs on the Diary · Vividyard book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Nolan Keller Vividyard',
                'attachment_ref' => 'Oslo File reference 4',
                'happened_at' => '2026-12-05 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-analytics-open'],
            [
                'title' => 'How Vividyard opens Clinic Analytics',
                'excerpt' => 'In Oslo, Vividyard runs Clinic Analytics as the daily book of the clinic, from the first quote to the paid invoice.',
                'body' => 'Vividyard in Oslo runs Clinic Analytics from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-analytics-monday'],
            [
                'title' => 'Clinic Analytics Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Analytics, then Money · Vividyard, then Diary · Vividyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
