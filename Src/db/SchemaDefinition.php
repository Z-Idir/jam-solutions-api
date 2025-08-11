<?php
namespace DB;
require_once __DIR__ . '/../../vendor/autoload.php';
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

class SchemaDefinition {
    public static function createTables(){
        self::createUsersTable();
        self::createJobOffersTable();
        self::createNumbersTable();
        self::createResetCodesTable();
    }
    public static function createUsersTable(){
    Capsule::schema()->create('users', function(Blueprint $table){
        $table->increments('id');
        $table->string('email')->unique();
        $table->string('password');
        $table->string('name');
        $table->timestamps();
    });
    }
    public static function createJobOffersTable() {
    Capsule::schema()->create('job_offers', function(Blueprint $table) {
        $table->increments('id');
        $table->string('title');
        $table->string('location');
        $table->enum('contract_type', ['CDI', 'CDD', 'Freelance', 'Stage', 'Alternance']);
        
        // Fixing salary to be a float
        $table->float('salary')->nullable();

        // Adding the new period field — we'll name it `salary_period` to avoid confusion
        $table->enum('salary_period', ['hour', 'day', 'week', 'month', 'year'])->nullable();

        $table->integer('number_of_positions')->default(1);
        $table->text('description')->nullable();
        $table->unsignedInteger('creator_id');
        $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
        $table->enum('work_time', ['full-time', 'part-time'])->default('full-time');
        $table->timestamps();

        $table->foreign('creator_id')
              ->references('id')
              ->on('users')
              ->onDelete('cascade');
    });
}


public static function createResetCodesTable(){
    Capsule::schema()->create('reset_codes', function(Blueprint $table){
        $table->increments('id');
        $table->unsignedInteger('user_id');
        $table->string('code');
        $table->dateTime('expires_at');
        $table->boolean('used')->default(false);
        $table->timestamps();

        $table->foreign('user_id')
              ->references('id')
              ->on('users')
              ->onDelete('cascade');
    });
}

public static function createNumbersTable(){
    Capsule::schema()->create('numbers', function(Blueprint $table){
        $table->increments('id');
        $table->string('tag'); // e.g. "Number of Clients"
        $table->integer('value');
        $table->string('symbol')->nullable(); // e.g. %, +%
        $table->integer('display_order')->default(0); // optional for ordering
        $table->timestamps();
    });
}

public static function createMembersTable() {
    Capsule::schema()->create('members', function (Blueprint $table) {
        $table->increments('id');
        $table->string('first_name');
        $table->string('last_name');
        $table->string('title');
        $table->integer('years_of_experience');
        $table->unsignedInteger('creator_id');
        $table->string('profile_picture')->nullable();
        $table->string('linkedin_profile')->nullable();
        $table->timestamps();

        $table->foreign('creator_id')->references('id')->on('users')->onDelete('cascade');
    });
}


public static function updateJobOffersTable() {
    Capsule::schema()->table('job_offers', function (Blueprint $table) {
        // Modify 'status' column if it exists
        if (Capsule::schema()->hasColumn('job_offers', 'status')) {
            $table->dropColumn('status');
        }
        $table->enum('status', ['draft', 'published', 'closed'])->default('draft');

        // Modify 'salary' column if it exists
        if (Capsule::schema()->hasColumn('job_offers', 'salary')) {
            $table->dropColumn('salary');
        }
        $table->float('salary')->nullable();

        // Add 'salary_period' column if it doesn't exist
        if (!Capsule::schema()->hasColumn('job_offers', 'salary_period')) {
            $table->enum('salary_period', ['hour', 'day', 'week', 'month', 'year'])->nullable();
        }
    });
}

    
public static function updateMembersTable() {
    Capsule::schema()->table('members',function(Blueprint $table){
        if(!Capsule::schema()->hasColumn('members','linkedin_profile')) {
            $table->string('linkedin_profile')->nullable()->after('profile_picture');
        }
    });
}

public static function updateNumbersTable() {
    Capsule::schema()->table('numbers', function (Blueprint $table) {
        // Drop the 'symbol' column if it exists
        if (Capsule::schema()->hasColumn('numbers', 'symbol')) {
            $table->dropColumn('symbol');
        }

        // Modify 'value' to become a string
        $table->string('value')->change();
    });
}

public static function createGuideDemandsTable() {
    Capsule::schema()->create('guide_demands', function (Blueprint $table) {
        $table->increments('id');
        $table->string('first_name');
        $table->string('last_name');
        $table->string('email');
        $table->string('company');
        $table->timestamps();
    });
}
}