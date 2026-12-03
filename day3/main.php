<?php

/* $filename = "test_input.txt"; */
$filename = "input.txt";

function getLocation(array $grid, int $y, int $x): string {
    if (isset($grid[$y]) && isset($grid[$y][$x])) {
        return $grid[$y][$x];
    }
    return "";
}

function isTree(string $character): bool {
    if ($character == "#") {
        return true;
    }
    return false;
}

function checkSquare(array $grid, int $curY, int $curX, int $steps): bool {
    $down = getLocation($grid, $curY + $steps, $curX);
    $right = getLocation($grid, $curY, $curX + $steps);
    $diagonal = getLocation($grid, $curY + $steps, $curX + $steps);
    if (!isTree($down)) { return false; }
    if (!isTree($right)) { return false; }
    if (!isTree($diagonal)) { return false; }
    return true;
}

function countRotatedSquares(array $grid, int $curY, int $curX): int {
    $squares = 0;
    for ($y=$curY; $y < count($grid); $y++) {
        for ($x=0; $x < count($grid); $x++) {
            /* On the first line, we only check right of x */
            if ($y == $curY && $x <= $curX) { continue; }

            if (isTree(getLocation($grid, $y, $x))) {
                $shiftX = $x - $curX;
                $shiftY = $y - $curY;
                if ($shiftX < 0 || $shiftY < 0) { continue; }

                $bottomLeftTreeY = $curY + $shiftX;
                $bottomLeftTreeX = $curX - $shiftY;
                if ($bottomLeftTreeX < 0 || $bottomLeftTreeY < 0) { continue; }
                if (!isTree(getLocation($grid, $bottomLeftTreeY, $bottomLeftTreeX))) { continue; }

                $bottomRightTreeY = $bottomLeftTreeY + $shiftY;
                $bottomRightTreeX = $bottomLeftTreeX + $shiftX;
                if ($bottomRightTreeX < 0 || $bottomRightTreeY < 0) { continue; }
                if (!isTree(getLocation($grid, $bottomRightTreeY, $bottomRightTreeX))) { continue; }

                /* don't search up */
                if ($bottomLeftTreeY <= $curY) { continue; }

                /* success */
                $squares++;
            }
        }
    }
    return $squares;
}

$grid = file($filename, FILE_IGNORE_NEW_LINES);

function partOne(array $grid): int {
    $size = count($grid);
    $squares = 0;
    for ($y=0; $y < $size; $y++) {
        for ($x=0; $x < $size; $x++) {
            if (isTree(getLocation($grid, $y, $x))) {
                $maxSteps = $size - $x + 1;
                for ($i=1; $i < $maxSteps; $i++) {
                    if (checkSquare($grid, $y, $x, $i)) {
                        $squares++;
                    }
                }
            }
        }
    }
    return $squares;
}

echo partOne($grid) . "\n";

function partTwo(array $grid): int {
    $size = count($grid);
    $squares = 0;
    for ($y=0; $y < $size; $y++) {
        for ($x=0; $x < $size; $x++) {
            if (isTree(getLocation($grid, $y, $x))) {
                $squares += countRotatedSquares($grid, $y, $x);
            }
        }
    }
    return $squares;
}

echo partTwo($grid) . "\n";


?>
