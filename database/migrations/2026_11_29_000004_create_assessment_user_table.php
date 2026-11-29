<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_user', function (Blueprint $table) {
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['assessment_id', 'user_id']);
        });

        DB::table('assessment_user')->insertUsing(
            ['assessment_id', 'user_id'],
            DB::table('grades')
                ->join('users', 'users.id', '=', 'grades.user_id')
                ->where('users.role', 'student')
                ->select('grades.assessment_id', 'grades.user_id')
                ->union(DB::table('assessments')
                ->join('users', 'users.id', '=', 'assessments.user_id')
                ->where('users.role', 'student')
                ->select('assessments.id', 'users.id'))
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_user');
    }
};
