<?php
require __DIR__ . "/vendor/autoload.php";
$app = require __DIR__ . "/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$ctrl = new App\Http\Controllers\SoftwareInventoryController();
try {
    $res = $ctrl->index();
    echo get_class($res) . "\n";
    if (method_exists($res, 'getName')) {
        echo $res->getName() . "\n";
    }
} catch (Throwable $e) {
    echo 'ERR: ' . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
