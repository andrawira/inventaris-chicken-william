<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'email')) {
            return;
        }

        foreach (['name', 'password'] as $requiredColumn) {
            if (! Schema::hasColumn('users', $requiredColumn)) {
                throw new RuntimeException("Kolom users.{$requiredColumn} tidak ditemukan; migrasi akun lama dibatalkan.");
            }
        }

        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'nama')) {
                $table->string('nama')->nullable();
            }

            if (! Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->unique();
            }

            if (! Schema::hasColumn('users', 'password_hash')) {
                $table->string('password_hash')->nullable();
            }

            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->nullable();
            }
        });

        DB::table('users')
            ->select(['id', 'name', 'email', 'password'])
            ->orderBy('id')
            ->chunkById(100, function (Collection $legacyUsers): void {
                foreach ($legacyUsers as $legacyUser) {
                    $usernameBase = Str::slug(Str::before($legacyUser->email, '@'), '_') ?: 'user';
                    $username = $usernameBase;
                    $suffix = 0;

                    while (DB::table('users')
                        ->where('username', $username)
                        ->where('id', '!=', $legacyUser->id)
                        ->exists()) {
                        $suffix = $suffix === 0 ? $legacyUser->id : $suffix + 1;
                        $username = $usernameBase.'_'.$suffix;
                    }

                    DB::table('users')
                        ->where('id', $legacyUser->id)
                        ->update([
                            'nama' => $legacyUser->name,
                            'username' => $username,
                            'password_hash' => $legacyUser->password,
                            'role' => 'admin_kasir',
                        ]);
                }
            });

        $columnsToRemove = array_values(array_filter(
            ['name', 'email', 'email_verified_at', 'password', 'remember_token'],
            fn (string $column): bool => Schema::hasColumn('users', $column),
        ));

        if (Schema::hasIndex('users', ['email'], 'unique')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropUnique(['email']);
            });
        }

        if ($columnsToRemove !== []) {
            Schema::table('users', function (Blueprint $table) use ($columnsToRemove): void {
                $table->dropColumn($columnsToRemove);
            });
        }
    }

    public function down(): void
    {
        throw new RuntimeException('Migrasi ini menghapus alamat email lama, sehingga tidak dapat dibatalkan dengan aman. Pulihkan cadangan database untuk mengembalikan skema sebelumnya.');
    }
};
