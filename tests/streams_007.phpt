--TEST--
compress.brotli streams read with chunk size exceeding internal buffer
--FILE--
<?php
$file = dirname(__FILE__) . '/streams_007.out';

// Use incompressible data and a read chunk larger than the internal
// buffer to exercise NEEDS_MORE_INPUT across multiple refills.
$chunk = 1024 * 1024;
$data = random_bytes(1024 * 1024); // uncompressible payload
var_dump(strlen($data) > 524288);

echo "Compress\n";
$dst = fopen('compress.brotli://' . $file, 'wb');
var_dump(fwrite($dst, $data) === strlen($data));
var_dump(fclose($dst));
var_dump(filesize($file) > 524288);

echo "Decompress\n";
$fp = fopen('compress.brotli://' . $file, 'rb');
stream_set_chunk_size($fp, $chunk);
$out = stream_get_contents($fp);
var_dump(fclose($fp));
var_dump(strlen($out) === strlen($data));
var_dump($out === $data);

// Exercise output produced during writes as well as on close.
$ctx = stream_context_create(array('brotli' => array('level' => 1)));
$dst = fopen('compress.brotli://' . $file, 'wb', false, $ctx);
stream_set_chunk_size($dst, $chunk);
var_dump(fwrite($dst, $data) === strlen($data));
var_dump(fclose($dst));
var_dump(brotli_uncompress(file_get_contents($file)) === $data);

@unlink($file);
?>
===DONE===
--EXPECTF--
bool(true)
Compress
bool(true)
bool(true)
bool(true)
Decompress
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
===DONE===
