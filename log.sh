#!/bin/bash
if [ $# -eq 0 ]; then
  ls storage/logs
  echo "enter YYYY-MM-DD as parameter"
  exit 1
fi

tail -f storage/logs/laravel-$1.log
