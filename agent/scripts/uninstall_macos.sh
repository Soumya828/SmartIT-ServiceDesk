#!/usr/bin/env bash
set -euo pipefail

PLIST_DST="/Library/LaunchDaemons/com.smartit.agent.plist"
DEST_BIN="/usr/local/bin/smartit-agent"
CONFIG_DIR="/usr/local/etc/smartit-agent"

sudo launchctl bootout system "$PLIST_DST" || true
sudo rm -f "$PLIST_DST"
sudo rm -f "$DEST_BIN"
sudo rm -rf "$CONFIG_DIR"

echo "smartit-agent uninstalled from macOS"
