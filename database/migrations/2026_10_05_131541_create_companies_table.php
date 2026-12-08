<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

        $table->foreignId('user_id')
              ->constrained('users')
              ->onDelete('cascade');

        $table->string('name');
        $table->text('description')->nullable();
        $table->string('website')->nullable();
        $table->string('location')->nullable();
        $table->string('industry')->nullable();
        $table->string('company_size')->nullable();
        $table->string('logo')->nullable();
        $table->string('status')->default('active');

        $table->timestamps();

        $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('companies');
    }
}
