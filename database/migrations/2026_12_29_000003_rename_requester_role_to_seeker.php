<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Phase 1 called this role "requester". Phase 2 calls it "seeker".
// This changes the existing role column, so no user is lost.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->renameRole('requester', 'seeker');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->renameRole('seeker', 'requester');
    }

    private function renameRole(string $old, string $new): void
    {
        // 1. Allow both names, so that existing users stay valid.
        Schema::table('users', function (Blueprint $table) use ($old, $new) {
            $table->enum('role', ['donor', $old, $new, 'admin'])->default($new)->change();
        });

        // 2. Move existing users to the new name.
        DB::table('users')->where('role', $old)->update(['role' => $new]);

        // 3. Remove the old name.
        Schema::table('users', function (Blueprint $table) use ($new) {
            $table->enum('role', ['donor', $new, 'admin'])->default($new)->change();
        });
    }
};
