--TEST--
Check stable PHP 8-compatible version
--FILE--
<?php
echo 'PHP Meminfo version: ', phpversion('meminfo'), "\n";
?>
--EXPECT--
PHP Meminfo version: 2.0.0
