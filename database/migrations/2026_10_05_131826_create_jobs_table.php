<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();

        $table->foreignId('company_id')
              ->constrained('companies')
              ->onDelete('cascade');

        $table->string('title');
        $table->text('description');
        $table->string('location')->nullable();
        $table->string('employment_type');
        $table->decimal('experience_min', 4, 1)->nullable();
        $table->decimal('experience_max', 4, 1)->nullable();
        $table->decimal('salary_min', 12, 2)->nullable();
        $table->decimal('salary_max', 12, 2)->nullable();
        $table->string('status')->default('draft');
        $table->date('application_deadline')->nullable();

        $table->timestamps();

        $table->index('company_id');
        $table->index('status');
        $table->index('location');
        $table->index('employment_type');
        $table->index('application_deadline');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jobs');
    }
}
