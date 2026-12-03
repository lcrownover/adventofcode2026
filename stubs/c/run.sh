#!/bin/bash

docker run --rm --platform linux/arm64 -v "$PWD":/usr/src/myapp -w /usr/src/myapp gcc:latest sh -c 'gcc -o /tmp/myapp main.c && /tmp/myapp'
