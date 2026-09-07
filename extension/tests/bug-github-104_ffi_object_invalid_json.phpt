--TEST--
Check that an object without debug properties (FFI\CType) does not break the JSON dump
--SKIPIF--
<?php
    if (!extension_loaded('json')) die('skip json ext not loaded');
    if (!extension_loaded('FFI')) die('skip FFI ext not loaded');
?>
--INI--
ffi.enable=1
--FILE--
<?php
    $ffiType = FFI::type('int');

    $dump = fopen('php://memory', 'rw');

    meminfo_dump($dump);

    rewind($dump);
    $meminfoData = json_decode(stream_get_contents($dump), true);
    fclose($dump);

    if (!is_array($meminfoData)) {
        echo "meminfo_dump JSON decode fail: ".json_last_error_msg()."\n";
        return;
    }

    echo "meminfo_dump JSON decode ok\n";

    $found = 'no';
    foreach ($meminfoData['items'] as $item) {
        if (isset($item['class']) && $item['class'] === 'FFI\\CType') {
            $found = 'yes';
        }
    }

    echo "FFI\\CType item present: ".$found."\n";

?>
--EXPECT--
meminfo_dump JSON decode ok
FFI\CType item present: yes
