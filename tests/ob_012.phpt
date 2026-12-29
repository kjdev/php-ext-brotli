--TEST--
ob_brotli_handler preserves compressed output across multiple input chunks
--INI--
brotli.output_compression_level=1
--ENV--
HTTP_ACCEPT_ENCODING=br
--FILE--
<?php
$chunk = str_repeat('0123456789abcdef', 512);
ob_start();
ob_start('ob_brotli_handler', strlen($chunk));
for ($i = 0; $i < 16; ++$i) {
    echo $chunk;
}
ob_end_flush();
$compressed = ob_get_clean();
var_dump(brotli_uncompress($compressed) === str_repeat($chunk, 16));
?>
--EXPECT--
bool(true)
