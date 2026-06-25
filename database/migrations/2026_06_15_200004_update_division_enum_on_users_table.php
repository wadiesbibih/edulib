<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn("users", "division")) {
            return;
        }

        // Remap old values to new ones
        DB::table("users")
            ->where("division", "informatique")
            ->update(["division" => "Développement informatique"]);
        DB::table("users")
            ->where("division", "gestion")
            ->update(["division" => "Gestion d'entreprise"]);

        // Widen to VARCHAR
        DB::statement(
            "ALTER TABLE users MODIFY COLUMN division VARCHAR(100) NULL",
        );
    }

    public function down(): void
    {
        if (!Schema::hasColumn("users", "division")) {
            return;
        }

        DB::statement(
            "ALTER TABLE users MODIFY COLUMN division VARCHAR(50) NULL",
        );
    }
};
