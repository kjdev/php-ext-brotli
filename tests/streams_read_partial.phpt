--TEST--
compress.brotli reads return only decoded bytes on the last chunk
--FILE--
<?php
$file = dirname(__FILE__) . '/streams_read_partial.out';
$url = 'compress.brotli://' . $file;
$data = random_bytes(2 * 65536 + 17);
file_put_contents($file, brotli_compress($data, 1));
$fp = fopen($url, 'rb');
stream_set_chunk_size($fp, 65536);
var_dump(fread($fp, 65536) === substr($data, 0, 65536));
var_dump(fread($fp, 65536) === substr($data, 65536, 65536));
var_dump(fread($fp, 65536) === substr($data, 131072));
fclose($fp);

file_put_contents($file, "\xff\xff");
var_dump(file_get_contents($url) === '');
unlink($file);
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
