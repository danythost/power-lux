<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@powerlux.com',
            'role' => 'admin',
        ]);

        // Create Sales Rep
        User::factory()->create([
            'name' => 'Sales Representative',
            'email' => 'sales@powerlux.com',
            'role' => 'sales',
        ]);

        // Create Installer
        User::factory()->create([
            'name' => 'Solar Installer',
            'email' => 'installer@powerlux.com',
            'role' => 'installer',
        ]);

        // Create a Customer
        $customer = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'customer@example.com',
            'role' => 'customer',
        ]);

        // Create Sample Leads
        \App\Domains\Leads\Lead::create([
            'customer_name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '123-456-7890',
            'address' => '789 Solar Way, Sunnyvale, CA',
            'monthly_energy_bill' => 250.00,
            'roof_type' => 'Composition Shingle',
            'status' => 'qualified',
        ]);

        // Create Sample Project for Customer
        \App\Domains\Projects\Project::create([
            'user_id' => $customer->id,
            'project_name' => 'Doe Solar Installation',
            'status' => 'permitting',
            'system_size_kw' => 8.5,
            'panel_count' => 24,
            'inverter_type' => 'SolarEdge SE7600H',
        ]);
    }
}
