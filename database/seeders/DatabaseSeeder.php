<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin_role']);
        $managerRole = Role::firstOrCreate(['name' => 'manager_role']);

        $user = User::factory()->create([
            'id'=>1,
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('admin'),
        ]);
        $user->assignRole($adminRole);

        $user = User::factory()->create([
            'id'=>2,
            'name' => 'Manager',
            'email' => 'manager@test.com',
            'password' => Hash::make('manager'),
        ]);
        $user->assignRole($managerRole);

        $this->call([
            CustomerSeeder::class,
            TicketSeeder::class,
        ]);

        foreach (Ticket::all() as $ticket) {
            $img = 'img/'.rand(1,3).'.jpg';
            $ticket->addMedia(public_path($img))->preservingOriginal()->toMediaCollection('customer');
        }
    }
}
