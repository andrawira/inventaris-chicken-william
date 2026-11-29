<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MigrateLegacyUsersTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_accounts_keep_their_passwords_and_receive_unique_usernames(): void
    {
        Schema::dropIfExists('transaksi_persediaan');
        Schema::drop('users');
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        $ownerPassword = Hash::make('owner-password');
        $adminPassword = Hash::make('admin-password');

        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Pemilik Lama',
                'email' => 'owner@example.test',
                'password' => $ownerPassword,
            ],
            [
                'id' => 2,
                'name' => 'Admin Lama',
                'email' => 'owner@another.test',
                'password' => $adminPassword,
            ],
        ]);

        $migration = require database_path('migrations/2026_11_25_174357_migrate_legacy_user_accounts_to_username_auth.php');
        $migration->up();

        $this->assertDatabaseHas('users', [
            'id' => 1,
            'nama' => 'Pemilik Lama',
            'username' => 'owner',
            'password_hash' => $ownerPassword,
            'role' => 'admin_kasir',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => 2,
            'username' => 'owner_2',
            'password_hash' => $adminPassword,
            'role' => 'admin_kasir',
        ]);
        $this->assertFalse(Schema::hasColumn('users', 'email'));
        $this->assertFalse(Schema::hasColumn('users', 'password'));
        $this->assertTrue(Auth::attempt([
            'username' => 'owner',
            'password' => 'owner-password',
        ]));
    }

    public function test_migration_leaves_the_new_user_schema_unchanged(): void
    {
        $migration = require database_path('migrations/2026_11_25_174357_migrate_legacy_user_accounts_to_username_auth.php');
        $migration->up();

        $this->assertTrue(Schema::hasColumn('users', 'username'));
        $this->assertTrue(Schema::hasColumn('users', 'password_hash'));
    }
}
