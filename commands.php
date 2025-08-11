<?php
require_once __DIR__. "/vendor/autoload.php";
use DB\migrate;

try {
    $descriptions = [
        'hello' => 'prints hello',
        'migrate' => 'creates the database tables defined inside of : Src/db/SchemaDefinition.php corresponding functions are prefixed with create',
        'migrate:update' => 'modifies tables as specified inside : Src/db/SchemaDefinition.php corresponding functions are prefixed with update',
        'migrate:add-tables' => 'modifies tables as specified inside : Src/db/SchemaDefinition.php corresponding functions are prefixed with create',
        'seed:admin' => 'creates the super admin using the SUPER_ADMIN_PASSWORD, SUPER_ADMIN_USERNAME and SUPER_ADMIN_EMAIL variables defined inside of the .env file(s)',
        'help' => 'prints description for all available commands',
        'generate-docs' => "generates the documentation using the Open API library, accessible via server/docs/dist"
    ];

    $commands = [
        'migrate' => fn() => migrate::migration(),
        'migrate:update' => fn() => migrate::update(),
        'migrate:add-tables' => fn() => migrate::addTables(),
        'seed:admin' => fn() => migrate::seedAdmin(),
        'hello' => function() { echo "hello"; },
        'generate-docs' => function () {
            $cmd = PHP_OS_FAMILY === 'Windows'
            ? 'vendor\\bin\\openapi.bat Src\\Controllers Src\\Schemas -o docs\\dist\\openapi.yaml'
            : './vendor/bin/openapi Src/Controllers Src/Schemas -o docs/dist/openapi.yaml';
            echo "Running OpenAPI generator...\n";
            $returnCode = 0;
            exec($cmd . ' 2>&1', $output, $returnCode);
            echo "return code : $returnCode";
            echo implode("\n", $output) . "\n";

            if ($returnCode === 0) {
                echo "Documentation generated successfully\n";
                return;
            } elseif ($returnCode === 1) {
                echo "Generated with warnings. Check output at docs/dist/openapi.yaml\n";
                return;
            } else {
                echo "Failed to generate docs. Exit code: $returnCode\n";
                return;
            }
            echo "Documentation generated successfully\n";
        },
        'help' => function() use (&$descriptions,&$commands) {
            echo "available commands: \n" ;
            foreach(array_keys($commands) as $cmd){
                $desc = array_key_exists($cmd,$descriptions) ? $descriptions[$cmd] : 'no description available';
                echo " - $cmd : ". $desc ."\n";
            }
        }
    ];
    $input = $argv['1'] ?? 'help';
    if(!array_key_exists($input,$commands) ){
        echo "unknown command $input";
        if(is_callable(call_user_func($commands[$input]))){
            call_user_func($commands['help']);
        }
        exit;
    }
    if(is_callable(call_user_func($commands[$input]))){
        call_user_func($commands[$input]);
    }

}catch(Exception $e) {
    echo "An error occured while executing command : $e";
}
