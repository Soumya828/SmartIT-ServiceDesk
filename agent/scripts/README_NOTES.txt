Notes for maintainers:

- Scripts assume they are invoked from the agent/ directory. Adjust paths if calling from elsewhere.
- Ensure built binary is named 'smartit-agent' before running Linux/macOS install scripts.
- For macOS, scripts install system-level LaunchDaemon; modify PLIST_DST in the script to install per-user if desired.
- Review plist and systemd unit files for environment-specific paths before deployment.
