--TEST--
CURLOPT_PROTOCOLS_STR ALL cannot enable file URLs with open_basedir
--EXTENSIONS--
curl
--SKIPIF--
<?php
if (!defined('CURLOPT_PROTOCOLS_STR')) {
    die('skip requires libcurl 7.85.0 or newer');
}
?>
--FILE--
<?php
ini_set('open_basedir', sys_get_temp_dir());

$ch = curl_init();
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_URL, 'file://' . __FILE__);
@curl_setopt($ch, CURLOPT_PROTOCOLS_STR, 'ALL');
$result = curl_exec($ch);

if ($result !== false) {
    throw new AssertionError('ASSERTION FAILED: cURL read a file URL with open_basedir enabled');
}

echo "file URL blocked\n";
curl_close($ch);
?>
--EXPECT--
file URL blocked
