--TEST--
One-shot and incremental decompression across output buffer boundaries
--FILE--
<?php
foreach (array(262143, 262144, 262145, 524289) as $size) {
    $data = str_repeat('a', $size);
    $compressed = brotli_compress($data, 1);
    var_dump(brotli_uncompress($compressed) === $data);
    $ctx = brotli_uncompress_init();
    var_dump(brotli_uncompress_add($ctx, $compressed, BROTLI_FINISH) === $data);
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
