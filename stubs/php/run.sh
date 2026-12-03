#!/bin/bash

docker run -it --rm --name adventofcode2026day3 -v "$PWD":/usr/src/myapp -w /usr/src/myapp php:8.2-cli php main.php
