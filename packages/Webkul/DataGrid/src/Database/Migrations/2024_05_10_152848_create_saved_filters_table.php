<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('datagrid_saved_filters', function (Blueprint $table) {
            $table->id(); // auto increment primary key
            $table->unsignedBigInteger('user_id'); // user reference
            $table->string('name', 100);
            $table->string('src', 100);
            $table->json('applied');
            $table->timestamps();

            // Composite unique index with safe string lengths
            $table->unique(['user_id', 'name', 'src'], 'datagrid_saved_filters_user_id_name_src_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('datagrid_saved_filters');
    }
};