--TEST--
Reject a reentrant meminfo_dump call without corrupting the outer dump
--SKIPIF--
<?php
    if (!extension_loaded('json')) die('skip json ext not loaded');
?>
--FILE--
<?php
class ReentrantDumpStream
{
    public static $contents = '';
    private static $nested = false;

    public function stream_open($path, $mode, $options, &$openedPath)
    {
        return true;
    }

    public function stream_write($data)
    {
        if (!self::$nested) {
            self::$nested = true;
            $nestedDump = fopen('php://memory', 'rw');
            meminfo_dump($nestedDump);
            fclose($nestedDump);
        }

        self::$contents .= $data;
        return strlen($data);
    }
}

stream_wrapper_register('meminfo-test', ReentrantDumpStream::class);
set_error_handler(function ($severity, $message) {
    echo $message, "\n";
});

$dump = fopen('meminfo-test://dump', 'w');
meminfo_dump($dump);
fclose($dump);

echo json_decode(ReentrantDumpStream::$contents, true) === null
    ? "outer dump invalid\n"
    : "outer dump valid\n";
?>
--EXPECT--
meminfo_dump(): meminfo_dump() cannot be called while another dump is in progress
outer dump valid
