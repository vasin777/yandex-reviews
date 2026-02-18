<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('link', function (Blueprint $table) {
            $table->id();
            $table->string('link')->nullable();
            $table->timestamps();
        });


        DB::table('link')->insert([
            'link' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('link');
    }
};
