<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penerbits', function (Blueprint $table) {
            $table->id();
            $table->char('kodePenerbit', 25);
            $table->char('penerbit', 50);
            $table->timestamps(); // otomatis buat created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penerbits');
    }
};
