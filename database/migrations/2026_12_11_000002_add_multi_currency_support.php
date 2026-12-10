<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('users',fn(Blueprint $t)=>$t->char('country_code',2)->default('BD')->after('currency')); }
 public function down(): void { Schema::table('users',fn(Blueprint $t)=>$t->dropColumn('country_code')); }
};