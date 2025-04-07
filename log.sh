#!/bin/bash
if [ $# -eq 0 ]; then
  ls storage/logs
  echo "enter [type]-<YYYY>-<MM>-<DD> as parameter"
  exit 1
fi

tail -f storage/logs/balance-$1.log
