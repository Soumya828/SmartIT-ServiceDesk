#!/usr/bin/env bash
set -euo pipefail

BIN_SRC="$1"
CONFIG_SRC="${2:-config.json}"

if [ -z "$BIN_SRC" ]; then
  echo "Usage: $0 /path/to/smartit-agent [config.json]"
  exit 2
fi

sudo mkdir -p /etc/smartit-agent
sudo mkdir -p /var/log/smartit-agent

sudo cp "$BIN_SRC" /usr/local/bin/smartit-agent
sudo chmod 0755 /usr/local/bin/smartit-agent

if [ -f "$CONFIG_SRC" ]; then
  sudo cp "$CONFIG_SRC" /etc/smartit-agent/config.json
  sudo chmod 0600 /etc/smartit-agent/config.json
else
  echo "Warning: config file not provided; copy one to /etc/smartit-agent/config.json"
fi

sudo cp ../systemd/smartit-agent.service /etc/systemd/system/smartit-agent.service
sudo systemctl daemon-reload
sudo systemctl enable smartit-agent.service
sudo systemctl start smartit-agent.service

echo "smartit-agent installed and started"
