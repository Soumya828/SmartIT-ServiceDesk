# SmartIT Endpoint Agent

This agent collects hardware and software inventory and sends heartbeats to the SmartIT Laravel API.

## Build

Build the agent for your platform. Example (Linux/macOS):

```bash
# from agent/ directory
GOOS=linux GOARCH=amd64 go build -o smartit-agent
```

For Windows build on Windows or use cross-compilation:

```powershell
# on Windows
go build -o agent.exe
```

## Configuration

Copy `config.sample.json` to your chosen path (examples below use `/etc/smartit-agent/config.json` or `/usr/local/etc/smartit-agent/config.json`):

```json
{
  "server_url": "https://your-domain.com",
  "agent_uuid": "",
  "agent_token": "",
  "sync_interval_minutes": 30,
  "heartbeat_interval_minutes": 5
}
```

## Windows (native service)

The agent supports Windows services using built-in commands.

Install service:

```powershell
.\agent.exe install --config C:\path\to\config.json
```

Start service:

```powershell
.\agent.exe start
```

Stop service:

```powershell
.\agent.exe stop
```

Uninstall service:

```powershell
.\agent.exe stop
.\agent.exe uninstall
```

Run in foreground for testing:

```powershell
.\agent.exe run --config C:\path\to\config.json
```

## Linux (systemd)

From the `agent/` directory after building the binary:

Install and start (requires sudo):

```bash
# copy binary and config, then install service
./scripts/install_linux.sh /path/to/smartit-agent /path/to/config.json
```

Start/Stop/Enable commands (alternative manual):

```bash
sudo systemctl start smartit-agent
sudo systemctl stop smartit-agent
sudo systemctl enable smartit-agent
sudo systemctl disable smartit-agent
```

Uninstall:

```bash
./scripts/uninstall_linux.sh
```

Service file installed to `/etc/systemd/system/smartit-agent.service` and expects binary at `/usr/local/bin/smartit-agent` and config at `/etc/smartit-agent/config.json`.

## macOS (launchd)

Install (system-level, requires sudo):

```bash
./scripts/install_macos.sh /path/to/smartit-agent /path/to/config.json
```

Start/Stop (launchd):

```bash
# start
sudo launchctl bootstrap system /Library/LaunchDaemons/com.smartit.agent.plist
# stop
sudo launchctl bootout system /Library/LaunchDaemons/com.smartit.agent.plist
```

Uninstall:

```bash
./scripts/uninstall_macos.sh
```

Plist is installed to `/Library/LaunchDaemons/com.smartit.agent.plist` and binary to `/usr/local/bin/smartit-agent`.

## Logs

- Linux: `/var/log/smartit-agent` and `/usr/local/var/log/smartit-agent.log` (macOS)
- Windows: `agent.log` next to the config by default

## Security

- The agent stores `agent_token` in the config file with `0600` permissions where applicable. Keep the config directory protected and only accessible by privileged users.

## Notes

- The service scripts are simple helpers; review before running on production systems.
- The `kardianos/service` package is used for cross-platform service management on Windows; systemd and launchd are used for Linux/macOS respectively.
