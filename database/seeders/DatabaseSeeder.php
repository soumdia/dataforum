<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::findOrCreate('admin', 'web');
        Role::findOrCreate('comite', 'web');
        Role::findOrCreate('membre', 'web');

        $this->call(FichesSeeder::class);
        $this->call(GlossarySeeder::class);
        $this->call(SearchSynonymsSeeder::class);
        $this->call(ParcoursSeeder::class);
        $this->call(ProjetsSeeder::class);

        $configuredAdmin = config('dataforum.initial_admin');
        $isLocalEnvironment = app()->environment(['local', 'testing']);

        if (! $isLocalEnvironment && (! $configuredAdmin['email'] || ! $configuredAdmin['password'])) {
            return;
        }

        $admin = User::firstOrCreate(
            ['email' => $configuredAdmin['email'] ?: 'admin@dataforum.test'],
            [
                'name' => $configuredAdmin['name'],
                'password' => $configuredAdmin['password'] ?: 'password',
                'status' => 'professionnel',
                'organization' => 'Data Forum',
                'motivation' => 'Administration de la plateforme.',
                'account_status' => 'valide',
                'email_verified_at' => now(),
            ],
        );

        $admin->assignRole('admin');

        if ($isLocalEnvironment && ! app()->runningUnitTests()) {
            $this->call(DemoAccountsSeeder::class);
        }
    }
}
