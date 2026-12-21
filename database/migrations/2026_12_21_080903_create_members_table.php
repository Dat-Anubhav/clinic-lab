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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->integer('age');
            $table->date('dob');
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();//constrained() turns the tenant_id column into a real database foreign key. cascadeOnDelete() When a tenant is deleted, the rows that reference it are deleted too
            $table->enum('status', ['active', 'pending', 'disenrolled','deceased'])->default('active');
            $table->jsonb('meta')->nullable();//jsonb('meta') ek column banata hai jisme aap JSON data (key-value, jaise {"color": "red"}) store kar sakte ho.
            $table->timestamps();//timestamps() stores time like a plain clock reading. timestampsTz() also keeps the timezone information.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
