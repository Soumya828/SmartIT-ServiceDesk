#!/usr/bin/env bash
set -euo pipefail

sudo systemctl stop smartit-agent.service || true
sudo systemctl disable smartit-agent.service || true
sudo rm -f /etc/systemd/system/smartit-agent.service
sudo systemctl daemon-reload
sudo rm -f /usr/local/bin/smartit-agent

echo "smartit-agent uninstalled"
