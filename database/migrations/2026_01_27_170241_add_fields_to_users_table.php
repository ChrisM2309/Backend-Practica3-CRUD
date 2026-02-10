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
        Schema::table('users', function (Blueprint $table) {
            $table -> string('lastname')->after('name');
            $table -> string('username')->unique()->after('lastname');
            $table -> date('hiring_date')->after('username') -> nullable();
            $table -> string('dui', 10)->unique()->after('hiring_date');
            $table -> string('phone_number')->after('dui') -> nullable();
            $table -> date('birth_date')->after('phone_number'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table -> dropColumn('lastname'); 
            $table -> dropColumn('username');
            $table -> dropColumn('hiring_date');
            $table -> dropColumn('dui');
            $table -> dropColumn('phone_number');
            $table -> dropColumn('birth_date');
        });
    }
};
