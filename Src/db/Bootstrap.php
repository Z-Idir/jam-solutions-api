<?php
namespace DB;
use Illuminate\Database\Capsule\Manager as Capsule;

require_once __DIR__.'/../../vendor/autoload.php';
use Illuminate\Events\Dispatcher;
use Illuminate\Container\Container;
class Bootstrap{
    private static $booted = false;
    public static function boot(Array $config = [
        'driver'    => 'mysql',
        'host'      => 'localhost',
        'database'  => 'jam_solutions',
        'username'  => 'root',
        'password'  => '',
        'charset'   => 'utf8',
        'collation' => 'utf8_unicode_ci',
        'prefix'    => '',
    ]){
        if(self::$booted){
            return;
        }
        $capsule = new Capsule();
        
        $capsule->addConnection($config);
        // $capsule->setEventDispatcher(new Dispatcher(new Container));
        $capsule->setAsGlobal();
        $capsule->bootEloquent();
        self::$booted = true;
    }
    public static function cleanDatabase(){
        self::boot(); // Ensure the connection is booted
        Capsule::statement('SET FOREIGN_KEY_CHECKS=0;');
        $tables = Capsule::select("SHOW TABLES");
        foreach ($tables as $table) {
            $tableName = array_values((array) $table)[0]; // Get the table name from the stdClass object
            Capsule::table($tableName)->truncate();
        }
        Capsule::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

}