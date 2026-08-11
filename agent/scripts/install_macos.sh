#!/usr/bin/env bash
set -euo pipefail

BIN_SRC="$1"
CONFIG_SRC="${2:-config.json}"

if [ -z "$BIN_SRC" ]; then
  echo "Usage: $0 /path/to/smartit-agent [config.json]"
  exit 2
fi

DEST_BIN="/usr/local/bin/smartit-agent"
PLIST_DST="/Library/LaunchDaemons/com.smartit.agent.plist"
LOG_DIR="/usr/local/var/log"
CONFIG_DIR="/usr/local/etc/smartit-agent"

sudo mkdir -p "$LOG_DIR"
sudo mkdir -p "$CONFIG_DIR"

sudo cp "$BIN_SRC" "$DEST_BIN"
sudo chmod 0755 "$DEST_BIN"

if [ -f "$CONFIG_SRC" ]; then
  sudo cp "$CONFIG_SRC" "$CONFIG_DIR/config.json"
  sudo chmod 0600 "$CONFIG_DIR/config.json"
else
  echo "Warning: config file not provided; copy one to $CONFIG_DIR/config.json"
fi

sudo cp ../launchd/com.smartit.agent.plist "$PLIST_DST"
sudo chown root:wheel "$PLIST_DST"

sudo launchctl bootstrap system "$PLIST_DST" || sudo launchctl enable system/com.smartit.agent || true
sudo launchctl kickstart -k system/com.smartit.agent || true

echo "smartit-agent installed and started (system-level)"
