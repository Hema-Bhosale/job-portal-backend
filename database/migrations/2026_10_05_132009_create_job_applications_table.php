<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();

        $table->foreignId('job_id')
              ->constrained('jobs')
              ->onDelete('cascade');

        $table->foreignId('user_id')
              ->constrained('users')
              ->onDelete('cascade');

        $table->foreignId('job_seeker_profile_id')
              ->constrained('job_seeker_profiles')
              ->onDelete('cascade');

        $table->text('cover_letter')->nullable();
        $table->string('resume')->nullable();
        $table->string('status')->default('applied');
        $table->timestamp('applied_at')->useCurrent();

        $table->timestamps();

        $table->index('job_id');
        $table->index('user_id');
        $table->index('status');

        $table->unique(['job_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('job_applications');
    }
}
