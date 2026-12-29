--TEST--
brotli_compress preserves output across multiple buffer fills
--FILE--
<?php
$data = random_bytes(4194305);
$compressed = brotli_compress($data, 1);
var_dump(strlen($compressed) > 4194304);
var_dump(brotli_uncompress($compressed) === $data);
?>
--EXPECT--
bool(true)
bool(true)
