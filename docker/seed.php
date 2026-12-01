<?php
/*
 * Database seeding for the container.
 *   php seed.php init   import the demo seed if the database has no tables,
 *                       otherwise drop rows for uploaded images (their files live
 *                       on tmpfs and are gone after a restart)
 *   php seed.php reset  drop every table and re-import the demo seed
 */
if (PHP_SAPI !== 'cli') {
	exit(1);
}
$mode = $argv[1] ?? 'init';
$seed_file = '/opt/shoes/seed.sql';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = (int) (getenv('DB_PORT') ?: 3306);
$name = getenv('DB_NAME') ?: '';
$user = getenv('DB_USER') ?: '';
$pass = getenv('DB_PASSWORD') ?: '';

$db = null;
for ($i = 1; $i <= 30; $i++) {
	try {
		$db = new mysqli($host, $user, $pass, $name, $port);
		break;
	} catch (mysqli_sql_exception $e) {
		fwrite(STDERR, "seed: waiting for database ($i/30): " . $e->getMessage() . "\n");
		sleep(2);
	}
}
if (!$db) {
	fwrite(STDERR, "seed: database not reachable\n");
	exit(1);
}
$db->set_charset('utf8mb4');

function table_names(mysqli $db, $name)
{
	$stmt = $db->prepare("SELECT table_name FROM information_schema.tables WHERE table_schema = ?");
	$stmt->bind_param('s', $name);
	$stmt->execute();
	$out = array();
	foreach ($stmt->get_result()->fetch_all() as $row) {
		$out[] = $row[0];
	}
	return $out;
}

function import_seed(mysqli $db, $file)
{
	$sql = file_get_contents($file);
	$db->multi_query($sql);
	do {
		if ($res = $db->store_result()) {
			$res->free();
		}
	} while ($db->more_results() && $db->next_result());
}

$tables = table_names($db, $name);

if ($mode === 'reset') {
	$db->query('SET FOREIGN_KEY_CHECKS=0');
	foreach ($tables as $t) {
		$db->query('DROP TABLE IF EXISTS `' . str_replace('`', '``', $t) . '`');
	}
	$db->query('SET FOREIGN_KEY_CHECKS=1');
	import_seed($db, $seed_file);
	echo "seed: database reset to demo state\n";
} elseif (count($tables) === 0) {
	import_seed($db, $seed_file);
	echo "seed: imported demo data\n";
} else {
	// uploaded image files do not survive a restart: forget them
	$db->query("DELETE FROM ms_shoes_image WHERE image_name LIKE 'upload-%'");
	echo "seed: database already initialised (" . count($tables) . " tables)\n";
}
