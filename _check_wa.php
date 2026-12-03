<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo 'main_db=' . config('database.connections.mysql.database') . PHP_EOL;
echo 'wa_db=' . config('database.connections.mysql_wa.database') . PHP_EOL;
echo 'wa_host=' . config('database.connections.mysql_wa.host') . PHP_EOL;

try {
    $ok = DB::connection('mysql_wa')->select('SELECT 1 as ok');
    echo 'wa_conn=ok' . PHP_EOL;
} catch (Throwable $e) {
    echo 'wa_conn_err=' . $e->getMessage() . PHP_EOL;
    exit(1);
}

try {
    $tables = DB::connection('mysql_wa')->select('SHOW TABLES');
    echo 'tables=' . count($tables) . PHP_EOL;
    foreach ($tables as $t) {
        $name = array_values((array) $t)[0];
        if (stripos($name, 'client') !== false || stripos($name, 'nasabah') !== false || stripos($name, 'whatsapp') !== false || stripos($name, 'queue') !== false) {
            echo 'table:' . $name . PHP_EOL;
        }
    }
} catch (Throwable $e) {
    echo 'tables_err=' . $e->getMessage() . PHP_EOL;
}
