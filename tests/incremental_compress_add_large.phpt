--TEST--
Incremental compression drains buffered output with empty and non-empty final input
--FILE--
<?php
$data = random_bytes(600000);
foreach (array(BROTLI_PROCESS, BROTLI_FLUSH) as $mode) {
    foreach (array('', 'tail') as $tail) {
        $ctx = brotli_compress_init(5);
        $compressed = brotli_compress_add($ctx, $data, $mode);
        $compressed .= brotli_compress_add($ctx, $tail, BROTLI_FINISH);
        var_dump(brotli_uncompress($compressed) === $data . $tail);
    }
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
