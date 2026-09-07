--TEST--
Check that bytes that are not valid UTF-8 don't break the JSON dump
--SKIPIF--
<?php
    if (!extension_loaded('json')) die('skip json ext not loaded');
?>
--FILE--
<?php
    $myArray = [
        // Latin-1 copyright sign: a lone continuation byte, so invalid UTF-8
        "\xA9" => 'latin-1 copyright sign',
        // U+2708 AIRPLANE: valid UTF-8, must be left untouched
        "\xE2\x9C\x88" => 'valid utf-8 airplane',
    ];

    $dump = fopen('php://memory', 'rw');

    meminfo_dump($dump);

    rewind($dump);
    $meminfoData = json_decode(stream_get_contents($dump), true);
    fclose($dump);

    if (!is_array($meminfoData)) {
        echo "meminfo_dump JSON decode fail: ", json_last_error_msg(), "\n";
        return;
    }

    echo "meminfo_dump JSON decode ok\n";

    $dumpedKeys = [];
    foreach ($meminfoData['items'] as $item) {
        if (isset($item['children'])) {
            $dumpedKeys += $item['children'];
        }
    }

    // U+FFFD REPLACEMENT CHARACTER: the invalid byte must be substituted, not emitted raw
    echo "invalid byte replaced: ", (isset($dumpedKeys["\xEF\xBF\xBD"]) ? 'yes' : 'no'), "\n";
    echo "valid utf-8 preserved: ", (isset($dumpedKeys["\xE2\x9C\x88"]) ? 'yes' : 'no'), "\n";
?>
--EXPECT--
meminfo_dump JSON decode ok
invalid byte replaced: yes
valid utf-8 preserved: yes
