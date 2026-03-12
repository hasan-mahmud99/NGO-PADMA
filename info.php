<?php
echo "Server path: " . __DIR__ . "<br>";
echo "PHP version: " . phpversion() . "<br>";
echo "Parent dir: " . dirname(__DIR__) . "<br>";
$files = scandir(dirname(__DIR__));
echo "Folders next to padmabd.org: <br>";
foreach($files as $f) { echo "- $f <br>"; }