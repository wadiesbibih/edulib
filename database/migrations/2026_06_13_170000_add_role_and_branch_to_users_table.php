<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Role column already exists from an earlier migration.
     * Semaine 1 alignment is handled in update_role_enum_to_trainee_director.
     */
    public function up(): void
    {
        //
    }

    public function down(): void
    {
        //
    }
};
