<?php

namespace Database\Seeders;

use App\Enums\LeaseStatus;
use App\Enums\MaintenanceStatus;
use App\Enums\PaymentStatus;
use App\Enums\PropertyType;
use App\Enums\UnitStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Stancl\Tenancy\Database\Models\Domain;
use Stancl\Tenancy\Database\Models\Tenant;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tenantId = 'proptrack-demo';

        Tenant::firstOrCreate(['id' => $tenantId]);

        Domain::firstOrCreate(
            ['domain' => 'localhost'],
            ['tenant_id' => $tenantId]
        );

        // Set tenant context so HasTenantScoping doesn't throw
        app()->instance('currentTenantId', $tenantId);

        $this->seedUsers($tenantId);
        $this->seedRoles();
        $this->seedTenantData($tenantId);

        $this->command->info('✅ Seeded successfully!');
        $this->command->info('');
        $this->command->info('Login credentials:');
        $this->command->info('  Admin:   admin@proptrack.com   / password');
        $this->command->info('  Manager: manager@proptrack.com / password');
        $this->command->info('  Renter:  renter@proptrack.com  / password');
    }

    private function seedRoles(): void
    {
        $roles = ['super_admin','org_admin','property_manager','maintenance_staff','accountant','renter_portal_user'];
        foreach ($roles as $role) {
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $assign = [
            'admin@proptrack.com'   => 'super_admin',
            'manager@proptrack.com' => 'property_manager',
            'renter@proptrack.com'  => 'renter_portal_user',
        ];

        foreach ($assign as $email => $role) {
            $user = \App\Models\User::where('email', $email)->first();
            if ($user) {
                $user->syncRoles([$role]);
            }
        }
    }

    private function seedUsers(string $tenantId): void
    {
        $users = [
            ['name' => 'Admin User',       'email' => 'admin@proptrack.com',   'password' => Hash::make('password'), 'tenant_id' => $tenantId],
            ['name' => 'Property Manager', 'email' => 'manager@proptrack.com', 'password' => Hash::make('password'), 'tenant_id' => $tenantId],
            ['name' => 'Jane Renter',      'email' => 'renter@proptrack.com',  'password' => Hash::make('password'), 'tenant_id' => $tenantId],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                array_merge($user, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }

    private function seedTenantData(string $tenantId): void
    {
        // Clear in correct FK order
        DB::table('maintenance_requests')->where('tenant_id', $tenantId)->delete();
        DB::table('payments')->where('tenant_id', $tenantId)->delete();
        DB::table('leases')->where('tenant_id', $tenantId)->delete();
        DB::table('renter_profiles')->where('tenant_id', $tenantId)->delete();
        DB::table('units')->where('tenant_id', $tenantId)->delete();
        DB::table('properties')->where('tenant_id', $tenantId)->delete();

        // Properties
        $prop1 = (string) Str::uuid();
        $prop2 = (string) Str::uuid();

        DB::table('properties')->insert([
            ['id' => $prop1, 'tenant_id' => $tenantId, 'name' => 'Sunrise Apartments', 'address' => '14 Ngong Road', 'city' => 'Nairobi', 'country' => 'Kenya', 'type' => PropertyType::Residential->value, 'description' => 'Modern residential apartments in Kilimani', 'created_at' => now(), 'updated_at' => now()],
            ['id' => $prop2, 'tenant_id' => $tenantId, 'name' => 'Westlands Plaza',    'address' => '5 Waiyaki Way',  'city' => 'Nairobi', 'country' => 'Kenya', 'type' => PropertyType::Commercial->value,  'description' => 'Commercial office space in Westlands',    'created_at' => now(), 'updated_at' => now()],
        ]);

        // Units
        $unitIds = [];
        $unitRows = [];
        foreach ([['A1',1,2,1,35000],['A2',1,3,2,40000],['A3',2,1,1,45000],['B1',2,2,1,50000],['B2',3,3,2,55000]] as $i => [$num,$floor,$beds,$baths,$rent]) {
            $id = (string) Str::uuid();
            $unitIds[] = $id;
            $unitRows[] = ['id' => $id, 'tenant_id' => $tenantId, 'property_id' => $prop1, 'unit_number' => $num, 'floor' => $floor, 'bedrooms' => $beds, 'bathrooms' => $baths, 'rent_cents' => $rent * 100, 'status' => $i < 3 ? UnitStatus::Occupied->value : UnitStatus::Vacant->value, 'created_at' => now(), 'updated_at' => now()];
        }
        DB::table('units')->insert($unitRows);

        // Renter profiles
        $r1 = (string) Str::uuid();
        $r2 = (string) Str::uuid();
        $r3 = (string) Str::uuid();
        $renterUserId = DB::table('users')->where('email', 'renter@proptrack.com')->value('id');

        DB::table('renter_profiles')->insert([
            ['id' => $r1, 'tenant_id' => $tenantId, 'user_id' => $renterUserId, 'first_name' => 'Jane', 'last_name' => 'Renter',  'email' => 'renter@proptrack.com', 'phone' => '+254700000003', 'national_id' => 'ID123456', 'kyc_status' => 'verified', 'created_at' => now(), 'updated_at' => now()],
            ['id' => $r2, 'tenant_id' => $tenantId, 'user_id' => null,          'first_name' => 'John', 'last_name' => 'Kamau',   'email' => 'john.kamau@email.com', 'phone' => '+254711000001', 'national_id' => 'ID789012', 'kyc_status' => 'verified', 'created_at' => now(), 'updated_at' => now()],
            ['id' => $r3, 'tenant_id' => $tenantId, 'user_id' => null,          'first_name' => 'Mary', 'last_name' => 'Wanjiku', 'email' => 'mary.w@email.com',     'phone' => '+254722000002', 'national_id' => 'ID345678', 'kyc_status' => 'pending',  'created_at' => now(), 'updated_at' => now()],
        ]);

        // Leases
        $l1 = (string) Str::uuid();
        $l2 = (string) Str::uuid();
        $l3 = (string) Str::uuid();

        DB::table('leases')->insert([
            ['id' => $l1, 'tenant_id' => $tenantId, 'unit_id' => $unitIds[0], 'renter_profile_id' => $r1, 'status' => LeaseStatus::Active->value, 'rent_cents' => 3500000, 'deposit_cents' => 7000000,  'starts_at' => now()->subMonths(6)->toDateString(), 'ends_at' => now()->addMonths(6)->toDateString(),  'signed_at' => now()->subMonths(6), 'terminated_at' => null, 'created_at' => now(), 'updated_at' => now()],
            ['id' => $l2, 'tenant_id' => $tenantId, 'unit_id' => $unitIds[1], 'renter_profile_id' => $r2, 'status' => LeaseStatus::Active->value, 'rent_cents' => 4000000, 'deposit_cents' => 8000000,  'starts_at' => now()->subMonths(3)->toDateString(), 'ends_at' => now()->addMonths(9)->toDateString(),  'signed_at' => now()->subMonths(3), 'terminated_at' => null, 'created_at' => now(), 'updated_at' => now()],
            ['id' => $l3, 'tenant_id' => $tenantId, 'unit_id' => $unitIds[2], 'renter_profile_id' => $r3, 'status' => LeaseStatus::Active->value, 'rent_cents' => 4500000, 'deposit_cents' => 9000000,  'starts_at' => now()->subMonth()->toDateString(),  'ends_at' => now()->addMonths(11)->toDateString(), 'signed_at' => now()->subMonth(),  'terminated_at' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Payments
        $payments = [];
        foreach ([[$l1,$r1],[$l2,$r2],[$l3,$r3]] as [$leaseId, $renterId]) {
            for ($m = 0; $m < 3; $m++) {
                $payments[] = ['id' => (string) Str::uuid(), 'tenant_id' => $tenantId, 'lease_id' => $leaseId, 'invoice_id' => null, 'renter_profile_id' => $renterId, 'amount_cents' => 3500000, 'status' => PaymentStatus::Completed->value, 'gateway' => 'mpesa', 'gateway_reference' => 'MPE' . strtoupper(Str::random(8)), 'phone' => '+25470000000' . $m, 'idempotency_key' => (string) Str::uuid(), 'paid_at' => now()->subMonths(2 - $m), 'created_at' => now()->subMonths(2 - $m), 'updated_at' => now()->subMonths(2 - $m)];
            }
        }
        DB::table('payments')->insert($payments);

        // Maintenance requests
        DB::table('maintenance_requests')->insert([
            ['id' => (string) Str::uuid(), 'tenant_id' => $tenantId, 'unit_id' => $unitIds[0], 'renter_profile_id' => $r1, 'title' => 'Leaking kitchen tap',      'description' => 'The kitchen tap has been dripping for 2 days.', 'status' => MaintenanceStatus::InProgress->value, 'priority' => 'medium', 'photo_paths' => null, 'assigned_at' => now()->subDays(2), 'closed_at' => null,            'created_at' => now()->subDays(3), 'updated_at' => now()->subDays(2)],
            ['id' => (string) Str::uuid(), 'tenant_id' => $tenantId, 'unit_id' => $unitIds[1], 'renter_profile_id' => $r2, 'title' => 'Broken window latch',      'description' => 'Bedroom window latch is broken.',               'status' => MaintenanceStatus::Open->value,       'priority' => 'high',   'photo_paths' => null, 'assigned_at' => null,             'closed_at' => null,            'created_at' => now()->subDay(),   'updated_at' => now()->subDay()],
            ['id' => (string) Str::uuid(), 'tenant_id' => $tenantId, 'unit_id' => $unitIds[2], 'renter_profile_id' => $r3, 'title' => 'Power socket not working', 'description' => 'Living room socket is dead.',                   'status' => MaintenanceStatus::Closed->value,     'priority' => 'low',    'photo_paths' => null, 'assigned_at' => now()->subDays(5), 'closed_at' => now()->subDay(), 'created_at' => now()->subDays(6), 'updated_at' => now()->subDay()],
        ]);
    }
}
