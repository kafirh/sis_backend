<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sites', function (Blueprint $table) {

            $table->id();

            $table->string('nama_site')->index();
        
            $table->string('kode_site')->unique();
        
            $table->string('area')->nullable()->index();
        
            $table->text('alamat')->nullable();
        
            $table->string('domain')->nullable()->unique();
        
            $table->string('status')->nullable()->index();
        
            // Super Site
            $table->foreignId('super_site_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        
            // Manager Security
            $table->foreignId('manager_security_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        
            $table->timestamps();
        
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sites');
    }
};
