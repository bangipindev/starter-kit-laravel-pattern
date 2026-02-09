<?php

namespace Database\Seeders;

use Database\Seeders\Masterdata\{BomItemSeeder, BomSeeder, CategorySeeder, ClientSeeder, CompanySeeder, CustomerAddressSeeder, CustomerCoordinateSeeder, CustomerSeeder, DriverSeeder, GudangSeeder, ItemSeeder, MarketingSeeder, NopolisiSeeder, OptionSeeder, PlastikGroupSeeder, ReturAlasanSeeder, SuperAdminSeeder, SupplierAddressSeeder, SupplierSeeder, UserRoleSeeder, UserSeeder, YieldBenchmarkSeeder};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (isAppsName()) {
            $this->call([
                UserSeeder::class,
                SuperAdminSeeder::class,
            ]);

            $this->command->info('Basic table CGL seeded! Seeder Running in Background');
        }
    }
}
