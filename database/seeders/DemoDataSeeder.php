<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Wallet;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'Super Admin' => 'admin@openseller.ma',
            'Finance Admin' => 'finance@openseller.ma',
            'Vendor / Brand Owner' => 'vendor@openseller.ma',
            'Call-Center Agent' => 'agent@openseller.ma',
            'Fulfillment / Warehouse Operator' => 'warehouse@openseller.ma',
            'Courier Partner' => 'courier@openseller.ma',
            'Supplier / Manufacturer' => 'supplier@openseller.ma',
        ];

        foreach ($roles as $roleName => $email) {
            $user = User::create([
                'uuid' => (string) Str::uuid(),
                'email' => $email,
                'password' => bcrypt('password'),
                'is_active' => true,
                'kyc_status' => 'approved',
            ]);

            $user->assignRole($roleName);

            UserProfile::create([
                'user_id' => $user->id,
                'full_name' => $roleName . ' Demo User',
                'city' => 'Casablanca',
            ]);

            Wallet::create([
                'user_id' => $user->id,
                'balance_mad' => 0,
            ]);
        }
    }
}
