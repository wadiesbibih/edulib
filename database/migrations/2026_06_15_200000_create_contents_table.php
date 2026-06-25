<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create("contents", function (Blueprint $table) {
            $table->id();
            $table->string("title");
            $table->text("body");
            $table->enum("type", ["lesson", "manual"]);
            $table->string("division");
            $table->unsignedTinyInteger("year"); // 1 or 2
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("contents");
    }
};
