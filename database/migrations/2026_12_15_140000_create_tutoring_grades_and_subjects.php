<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateTutoringGradesAndSubjects extends Migration
{
    public function up()
    {
        Schema::create('tutoring_grades', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('tutoring_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('grade_id');
            $table->string('name', 120);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->unique(['grade_id', 'name']);
            $table->foreign('grade_id')->references('id')->on('tutoring_grades');
        });

        Schema::table('tutoring_classes', function (Blueprint $table) {
            $table->unsignedBigInteger('grade_id')->nullable()->after('subject_key');
            $table->unsignedBigInteger('subject_id')->nullable()->after('grade_id');
        });

        $now = now();
        $gradeIds = [];
        $subjectIds = [];

        foreach (DB::table('tutoring_classes')->orderBy('id')->get() as $class) {
            $parts = preg_split('/\s*·\s*/u', (string) $class->subject, 2);
            if (is_array($parts) && count($parts) === 2 && trim($parts[0]) !== '' && trim($parts[1]) !== '') {
                $subjectName = trim($parts[0]);
                $gradeName = trim($parts[1]);
            } else {
                $subjectName = trim((string) ($class->subject_key ?: $class->subject));
                $gradeName = 'Chưa phân lớp';
            }

            if (!isset($gradeIds[$gradeName])) {
                $sort = 200;
                if (preg_match('/(\d+)/', $gradeName, $match)) {
                    $sort = (int) $match[1];
                }
                $gradeIds[$gradeName] = DB::table('tutoring_grades')->insertGetId([
                    'name' => $gradeName,
                    'sort' => $sort,
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $pair = $gradeName . "\0" . $subjectName;
            if (!isset($subjectIds[$pair])) {
                $subjectIds[$pair] = DB::table('tutoring_subjects')->insertGetId([
                    'grade_id' => $gradeIds[$gradeName],
                    'name' => $subjectName,
                    'sort' => 0,
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('tutoring_classes')->where('id', $class->id)->update([
                'grade_id' => $gradeIds[$gradeName],
                'subject_id' => $subjectIds[$pair],
                'subject_key' => $subjectName,
                'subject' => $subjectName . ' · ' . $gradeName,
            ]);
        }

        Schema::table('tutoring_classes', function (Blueprint $table) {
            $table->foreign('grade_id')->references('id')->on('tutoring_grades');
            $table->foreign('subject_id')->references('id')->on('tutoring_subjects');
        });
    }

    public function down()
    {
        Schema::table('tutoring_classes', function (Blueprint $table) {
            $table->dropForeign(['grade_id']);
            $table->dropForeign(['subject_id']);
            $table->dropColumn(['grade_id', 'subject_id']);
        });
        Schema::dropIfExists('tutoring_subjects');
        Schema::dropIfExists('tutoring_grades');
    }
}
