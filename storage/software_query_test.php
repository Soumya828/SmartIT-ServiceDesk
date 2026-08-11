<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Models\AssetSoftwareDetail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$detail = new AssetSoftwareDetail();
$table = $detail->getTable();

$q = AssetSoftwareDetail::query()
	->select('software_name', DB::raw('count(*) as installed_count'));

if (Schema::hasColumn($table, 'publisher')) {
	$q->addSelect('publisher')->groupBy('software_name', 'publisher');
} else {
	$q->selectRaw('NULL as publisher')->groupBy('software_name');
}

echo $q->toSql() . PHP_EOL;
echo $table . PHP_EOL;
echo Schema::hasColumn($table, 'publisher') ? 'yes' : 'no';
