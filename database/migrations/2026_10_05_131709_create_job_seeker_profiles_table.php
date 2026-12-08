<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobSeekerProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_seeker_profiles', function (Blueprint $table) {
             $table->id();

        $table->foreignId('user_id')
              ->constrained('users')
              ->onDelete('cascade');

        $table->string('phone')->nullable();
        $table->string('headline')->nullable();
        $table->text('bio')->nullable();
        $table->string('resume')->nullable();
        $table->text('skills')->nullable();
        $table->decimal('experience_years', 4, 1)->nullable();
        $table->text('education')->nullable();
        $table->string('location')->nullable();

        $table->timestamps();

        $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('job_seeker_profiles');
    }
}
