<?php
namespace DB;
require_once __DIR__.'/../../vendor/autoload.php';
use DB\SchemaDefinition;
use DB\Bootstrap;
use Illuminate\Support\Facades\Schema;
use App\EnvConfig;
use Exception;
use Illuminate\Support\Facades\Schedule;

Bootstrap::boot();
EnvConfig::setUp();
$command = $argv[1] ?? null;
// MIGRATIONS SECTION
if($command === 'migrate'){
    SchemaDefinition::createUsersTable();
    SchemaDefinition::createJobOffersTable();
    SchemaDefinition::createResetCodesTable();
    SchemaDefinition::createNumbersTable();
    SchemaDefinition::createMembersTable();
    SchemaDefinition::createGuideDemandsTable();

    echo "Migration completed\n";
}

// UPDATES SECTION
if($command === 'migrate:update'){
    SchemaDefinition::updateJobOffersTable();
    echo "tables modified successfully\n";
}
if($command === 'migrate:add-tables') {
    SchemaDefinition::createGuideDemandsTable();
    echo 'New tables created successfully';
}

if ($command === 'seed:admin') {
    seedAdmin();
}

function seedAdmin(){
    $email = $_ENV['SUPER_ADMIN_EMAIL'] ?? null;
    $username = $_ENV['SUPER_ADMIN_USERNAME'] ?? null;

    if (!$email || !$username) {
        echo "Missing SUPER_ADMIN_EMAIL or SUPER_ADMIN_USERNAME in .env\n";
        exit;
    }

    $existing = \DAO\User::where('email', $email)->first();
    if ($existing) {
        echo "Super admin already exists.\n";
        exit;
    }

    $user = \DAO\User::create([
        'name' => $username,
        'email' => $email,
        'password' => password_hash($_ENV['SUPER_ADMIN_PASSWORD'], PASSWORD_BCRYPT),
        // Add any other needed fields
    ]);

    echo "Super admin created: ID {$user->id}\n";
}

class migrate {
    public static function migration(){
        try{
            SchemaDefinition::createUsersTable();
            SchemaDefinition::createJobOffersTable();
            SchemaDefinition::createResetCodesTable();
            SchemaDefinition::createNumbersTable();
            SchemaDefinition::createMembersTable();
            SchemaDefinition::createGuideDemandsTable();
        }catch(Exception $e){
            echo $e;
        }
    }
    public static function update(){
        try{
            SchemaDefinition::updateNumbersTable();
            SchemaDefinition::updateMembersTable();
            SchemaDefinition::updateJobOffersTable();
            echo "tables modified successfully\n";

        }catch(Exception $e){
            echo $e;
        }
    }
    public static function addTables(){
        try{
            SchemaDefinition::createGuideDemandsTable();
        }catch(Exception $e){
            echo $e;
        }
    }
    public static function seedAdmin(){
        try{
            seedAdmin();
        }catch(Exception $e){
            echo $e;
        }
    }
}
