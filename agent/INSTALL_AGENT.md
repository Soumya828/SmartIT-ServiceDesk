# SmartIT Agent Installation Guide

A minimal guide to build and install the SmartIT endpoint agent.

## 1. Build the agent

### Linux / macOS
```bash
cd agent
GOOS=linux GOARCH=amd64 go build -o smartit-agent
```

### Windows
```powershell
cd agent
go build -o smartit-agent.exe
```

## 2. Prepare configuration

Copy the sample config file and update it:

```bash
cp agent/config.sample.json /etc/smartit-agent/config.json
```

Edit `server_url` to point to your SmartIT web app URL, for example:

```json
{
  "server_url": "http://127.0.0.1:8000",
  "agent_uuid": "",
  "agent_token": "",
  "sync_interval_minutes": 30,
  "heartbeat_interval_minutes": 5
}
```

Leave `agent_uuid` and `agent_token` empty on first run so the agent can register automatically.

## 3. Run the agent for testing

### Linux / macOS
```bash
./smartit-agent run --config /etc/smartit-agent/config.json
```

### Windows
```powershell
.\smartit-agent.exe run --config C:\path\to\config.json
```

## 4. Install as a service

### Linux (systemd)
```bash
cd agent
sudo ./scripts/install_linux.sh /usr/local/bin/smartit-agent /etc/smartit-agent/config.json
sudo systemctl start smartit-agent
sudo systemctl enable smartit-agent
```

### macOS (launchd)
```bash
cd agent
sudo ./scripts/install_macos.sh /usr/local/bin/smartit-agent /usr/local/etc/smartit-agent/config.json
sudo launchctl bootstrap system /Library/LaunchDaemons/com.smartit.agent.plist
```

### Windows
```powershell
cd agent
.\smartit-agent.exe install --config C:\path\to\config.json
.\smartit-agent.exe start
```

To stop and uninstall:
```powershell
.\smartit-agent.exe stop
.\smartit-agent.exe uninstall
```
