<?php

$filename = "test_input.txt";
/* $filename = "input.txt"; */

$lines = file($filename, FILE_IGNORE_NEW_LINES);

for ($i=0; $i < count($lines); $i++) {
    echo "$lines[$i]\n";
}

?>
