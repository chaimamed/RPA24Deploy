<?php

namespace Database\Seeders;

use App\Enums\LicenseStatus;
use App\Models\License;
use App\Models\Pack;
use App\Models\Product;
use App\Models\Slot;
use App\Models\User;
use App\Services\ShareKeyService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DevBootstrapSeeder extends Seeder
{
    public function run(): void
    {
        // --- USERS ---
        // Owner (regular user)
        $owner = User::firstOrCreate(
            ['email' => 'owner@example.com'],
            [
                'first_name' => 'Owner',
                'last_name'  => 'User',
                'username'   => 'owner',
                'password'   => Hash::make('password'),
                'role'       => 'user',           // <— NOT admin
                'email_verified_at' => now(),
            ]
        );

        // A second regular user for sharing tests
        $user2 = User::firstOrCreate(
            ['email' => 'user2@example.com'],
            [
                'first_name' => 'Test',
                'last_name'  => 'User2',
                'username'   => 'user2',
                'password'   => Hash::make('password'),
                'role'       => 'user',
                'email_verified_at' => now(),
            ]
        );

        // Real admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'first_name' => 'Admin',
                'last_name'  => 'User',
                'username'   => 'admin',
                'password'   => Hash::make('password'),
                'role'       => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Real superadmin
        $super = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'first_name' => 'Super',
                'last_name'  => 'Admin',
                'username'   => 'superadmin',
                'password'   => Hash::make('password'),
                'role'       => 'superadmin',
                'email_verified_at' => now(),
            ]
        );

        // --- CATALOG PIECES (assumes CatalogSeeder ran) ---
        $product   = Product::where('slug','integrator')->firstOrFail();
        $fullPack  = Pack::where('slug','full-pack')->where('product_id',$product->id)->firstOrFail();
        $combPack  = Pack::where('slug','combination-pack')->where('product_id',$product->id)->firstOrFail();
        $specPack  = Pack::where('slug','spectrum-pack')->where('product_id',$product->id)->firstOrFail();

        // --- OWNER LICENSE + SLOTS ---
        $license = License::firstOrCreate(
            ['user_id'=>$owner->id, 'product_id'=>$product->id],
            [
                'license_no' => 'INT-' . str_pad((string)$owner->id, 5, '0', STR_PAD_LEFT),
                'start_date' => now()->subDays(1),
                'end_date'   => Carbon::now()->addDays(363),
                'status'     => LicenseStatus::Active,
            ]
        );

        $makeSlots = function ($pack, $count) use ($license, $owner) {
            $existing = Slot::where('license_id',$license->id)->where('pack_id',$pack->id)->count();
            $toMake = max(0, $count - $existing);
            for ($i=0; $i<$toMake; $i++) {
                Slot::create([
                    'license_id'     => $license->id,
                    'pack_id'        => $pack->id,
                    'owner_user_id'  => $owner->id,
                    'status'         => \App\Enums\SlotStatus::Free,
                ]);
            }
        };
        $makeSlots($fullPack, 5);
        $makeSlots($combPack, 3);
        $makeSlots($specPack, 3);

        // Ensure share keys exist for each pack (owner)
        $svc = app(ShareKeyService::class);
        $svc->ensureShareKey($owner, $fullPack);
        $svc->ensureShareKey($owner, $combPack);
        $svc->ensureShareKey($owner, $specPack);

        // Console hints
        $this->command->warn('---------- DEV CREDENTIALS ----------');
        $this->command->info('Owner (user):          owner@example.com      / password');
        $this->command->info('User2 (user):          user2@example.com      / password');
        $this->command->info('Admin:                 admin@example.com      / password');
        $this->command->info('Superadmin:            superadmin@example.com / password');
        $this->command->warn('-------------------------------------');

        // end of DevBootstrapSeeder::run()
        $days = $license->start_date->startOfDay()->diffInDays($license->end_date->endOfDay()) + 1;

        // Sum monthly price * count across packs
        $monthlySum =
            $fullPack->price_monthly_dzd * 5 +
            $combPack->price_monthly_dzd * 3 +
            $specPack->price_monthly_dzd * 3;

        // simple 30-day proration
        $license->total_paid_dzd = (int) round(($monthlySum * $days) / 30, 0);
        $license->save();
    }
}