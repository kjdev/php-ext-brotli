--TEST--
brotli_compress preserves output across multiple buffer fills
--FILE--
<?php
$data = random_bytes(600000);
$compressed = brotli_compress($data, 1);
var_dump(strlen($compressed) > 524288);
var_dump(brotli_uncompress($compressed) === $data);
?>
--EXPECT--
bool(true)
bool(true)
