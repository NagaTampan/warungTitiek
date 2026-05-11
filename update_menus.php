<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

DB::statement("UPDATE menus SET category='Makanan' WHERE category IN ('Paket', 'Lauk', 'Sayur', 'Sayuran', 'Lauk Utama')");
DB::statement("UPDATE menus SET category='Snack' WHERE category = 'Gorengan'");
DB::statement("UPDATE menus SET is_active=1");

echo "Done\n";
