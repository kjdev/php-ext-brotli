--TEST--
brotli_uncompress handles output spanning multiple decoder windows
--FILE--
<?php
foreach (array(4194303, 4194304, 4194305, 8388625) as $size) {
    $data = str_repeat('a', $size);
    $compressed = brotli_compress($data, 1);
    var_dump(brotli_uncompress($compressed) === $data);
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
