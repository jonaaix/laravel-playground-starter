#!/bin/bash
if command -v ssh > /dev/null; then
    exit 0
fi
sudo_prefix=""
if [ "$(id -u)" -ne 0 ]; then
    sudo_prefix="sudo -n"
fi
# The entrypoint waits for this hook before leaving maintenance mode, so the install must detach.
nohup setsid bash -c "$sudo_prefix apt-get update -qq && DEBIAN_FRONTEND=noninteractive $sudo_prefix apt-get install -y -qq openssh-client" \
    >> /proc/1/fd/1 2>> /proc/1/fd/2 < /dev/null &
