--TEST--
Check that unreferenced circular object references are dumped
--SKIPIF--
<?php if (!extension_loaded('meminfo')) print 'skip'; ?>
--FILE--
<?php
class CycleNode
{
    public $peer;
}

$first = new CycleNode();
$second = new CycleNode();
$first->peer = $second;
$second->peer = $first;
unset($first, $second);

$dump = fopen('php://memory', 'rw');
meminfo_dump($dump, true);
rewind($dump);
$meminfoData = json_decode(stream_get_contents($dump), true);
fclose($dump);

$cycleNodeCount = 0;
foreach ($meminfoData['items'] as $item) {
    if (isset($item['class']) && $item['class'] === 'CycleNode') {
        $cycleNodeCount++;
    }
}

echo "Unreferenced cycle objects found: ".$cycleNodeCount."\n";
?>
--EXPECT--
Unreferenced cycle objects found: 2
