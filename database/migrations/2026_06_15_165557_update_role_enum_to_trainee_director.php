<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable("users")) {
            return;
        }

        if (Schema::hasColumn("users", "role")) {
            DB::statement(
                "ALTER TABLE users MODIFY COLUMN role VARCHAR(20) NOT NULL DEFAULT 'trainee'",
            );

            DB::table("users")
                ->whereIn("role", ["admin", "مدير"])
                ->update(["role" => "director"]);
            DB::table("users")
                ->whereIn("role", ["user", "متدرب"])
                ->update(["role" => "trainee"]);

            DB::statement(
                "ALTER TABLE users MODIFY COLUMN role ENUM('trainee', 'director') NOT NULL DEFAULT 'trainee'",
            );
        }

        if (
            Schema::hasColumn("users", "year_of_study") &&
            !Schema::hasColumn("users", "year")
        ) {
            DB::statement(
                "ALTER TABLE users CHANGE year_of_study year TINYINT UNSIGNED NULL",
            );
        }

        if (Schema::hasColumn("users", "division")) {
            DB::table("users")
                ->whereNull("division")
                ->update(["division" => "informatique"]);
            DB::table("users")
                ->whereNotIn("division", ["informatique", "gestion"])
                ->update(["division" => "informatique"]);

            DB::statement(
                "ALTER TABLE users MODIFY COLUMN division VARCHAR(100) NULL",
            );
        }

        if (Schema::hasColumn("users", "branch")) {
            Schema::table("users", function (Blueprint $table) {
                $table->dropColumn("branch");
            });
        }

        if (Schema::hasColumn("users", "branch_id")) {
            Schema::table("users", function (Blueprint $table) {
                $table->dropColumn("branch_id");
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable("users")) {
            return;
        }

        if (Schema::hasColumn("users", "role")) {
            DB::statement(
                "ALTER TABLE users MODIFY COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user'",
            );

            DB::table("users")
                ->where("role", "director")
                ->update(["role" => "admin"]);
            DB::table("users")
                ->where("role", "trainee")
                ->update(["role" => "user"]);

            DB::statement(
                "ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin') NOT NULL DEFAULT 'user'",
            );
        }

        if (
            Schema::hasColumn("users", "year") &&
            !Schema::hasColumn("users", "year_of_study")
        ) {
            DB::statement(
                "ALTER TABLE users CHANGE year year_of_study INT NULL",
            );
        }

        if (Schema::hasColumn("users", "division")) {
            DB::statement(
                "ALTER TABLE users MODIFY COLUMN division VARCHAR(255) NULL",
            );
        }
    }
};
