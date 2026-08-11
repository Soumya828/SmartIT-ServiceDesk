package collector

import (
    "encoding/json"
    "fmt"
    "net"
    "os"
    "os/exec"
    "runtime"
    "strings"
)

type SoftwareEntry struct {
    Name      string `json:"name"`
    Version   string `json:"version,omitempty"`
    Publisher string `json:"publisher,omitempty"`
}

type Inventory struct {
    AgentUUID        string          `json:"agent_uuid"`
    Hostname         string          `json:"hostname"`
    OSName           string          `json:"os_name"`
    OSVersion        string          `json:"os_version"`
    CPUModel         string          `json:"cpu_model"`
    CPUCount         int             `json:"cpu_count"`
    TotalRAMBytes    uint64          `json:"total_ram_bytes"`
    DiskTotalBytes   uint64          `json:"disk_total_bytes"`
    DiskFreeBytes    uint64          `json:"disk_free_bytes"`
    IPAddresses      []string        `json:"ip_addresses"`
    MACAddresses     []string        `json:"mac_addresses"`
    InstalledSoftware []SoftwareEntry `json:"installed_software"`
}

func CollectInventory(agentUUID string) Inventory {
    hostname, _ := os.Hostname()
    osName, osVersion := collectOSVersion()
    cpuModel := collectCPUModel()
    cpuCount := runtime.NumCPU()
    totalRAM := collectTotalRAM()
    diskTotal, diskFree := collectDiskUsage()
    ipAddresses, macAddresses := collectNetworkInterfaces()
    installedSoftware := collectInstalledSoftware()

    return Inventory{
        AgentUUID:        agentUUID,
        Hostname:         hostname,
        OSName:           osName,
        OSVersion:        osVersion,
        CPUModel:         cpuModel,
        CPUCount:         cpuCount,
        TotalRAMBytes:    totalRAM,
        DiskTotalBytes:   diskTotal,
        DiskFreeBytes:    diskFree,
        IPAddresses:      ipAddresses,
        MACAddresses:     macAddresses,
        InstalledSoftware: installedSoftware,
    }
}

func collectOSVersion() (string, string) {
    switch runtime.GOOS {
    case "windows":
        output, err := exec.Command("cmd", "/C", "ver").Output()
        if err == nil {
            return "windows", strings.TrimSpace(string(output))
        }
    case "darwin":
        output, err := exec.Command("sw_vers", "-productVersion").Output()
        if err == nil {
            return "darwin", strings.TrimSpace(string(output))
        }
    default:
        output, err := exec.Command("uname", "-sr").Output()
        if err == nil {
            parts := strings.Fields(strings.TrimSpace(string(output)))
            if len(parts) >= 2 {
                return parts[0], strings.Join(parts[1:], " ")
            }
            return "unix", strings.TrimSpace(string(output))
        }
    }
    return runtime.GOOS, ""
}

func collectCPUModel() string {
    switch runtime.GOOS {
    case "windows":
        output, err := exec.Command("cmd", "/C", "wmic cpu get Name /value").Output()
        if err == nil {
            return parseValueOutput(string(output), "Name")
        }
    case "darwin":
        output, err := exec.Command("sysctl", "-n", "machdep.cpu.brand_string").Output()
        if err == nil {
            return strings.TrimSpace(string(output))
        }
    default:
        output, err := exec.Command("bash", "-lc", "grep -m1 'model name' /proc/cpuinfo | cut -d: -f2").Output()
        if err == nil {
            return strings.TrimSpace(string(output))
        }
    }
    return ""
}

func collectTotalRAM() uint64 {
    switch runtime.GOOS {
    case "windows":
        output, err := exec.Command("cmd", "/C", "wmic computersystem get TotalPhysicalMemory /value").Output()
        if err == nil {
            return parseUint64(parseValueOutput(string(output), "TotalPhysicalMemory"))
        }
    case "darwin":
        output, err := exec.Command("sysctl", "-n", "hw.memsize").Output()
        if err == nil {
            return parseUint64(strings.TrimSpace(string(output)))
        }
    default:
        output, err := exec.Command("bash", "-lc", "grep MemTotal /proc/meminfo | awk '{print $2}'").Output()
        if err == nil {
            return parseUint64(strings.TrimSpace(string(output))) * 1024
        }
    }
    return 0
}

func collectDiskUsage() (uint64, uint64) {
    switch runtime.GOOS {
    case "windows":
        output, err := exec.Command("cmd", "/C", "wmic logicaldisk where DriveType=3 get Size,FreeSpace /format:csv").Output()
        if err == nil {
            return parseDiskUsageCSV(string(output))
        }
    default:
        output, err := exec.Command("bash", "-lc", "df -k / | tail -n 1").Output()
        if err == nil {
            return parseDFOutput(string(output))
        }
    }
    return 0, 0
}

func collectNetworkInterfaces() ([]string, []string) {
    var ips []string
    var macs []string

    interfaces, err := net.Interfaces()
    if err != nil {
        return ips, macs
    }

    for _, iface := range interfaces {
        if iface.Flags&net.FlagLoopback != 0 || iface.Flags&net.FlagUp == 0 {
            continue
        }
        if hw := iface.HardwareAddr.String(); hw != "" {
            macs = append(macs, hw)
        }
        addrs, err := iface.Addrs()
        if err != nil {
            continue
        }
        for _, addr := range addrs {
            ip := strings.Split(addr.String(), "/")[0]
            if ip != "" {
                ips = append(ips, ip)
            }
        }
    }

    return uniqueStrings(ips), uniqueStrings(macs)
}

func collectInstalledSoftware() []SoftwareEntry {
    switch runtime.GOOS {
    case "windows":
        return collectWindowsInstalledSoftware()
    case "darwin":
        return collectMacInstalledSoftware()
    default:
        return collectLinuxInstalledSoftware()
    }
}

func collectWindowsInstalledSoftware() []SoftwareEntry {
    output, err := exec.Command("powershell", "-NoProfile", "-Command", "Get-ItemProperty HKLM:\\Software\\Microsoft\\Windows\\CurrentVersion\\Uninstall\\* | Select-Object DisplayName, DisplayVersion | ConvertTo-Json").Output()
    if err != nil {
        return nil
    }

    var items []map[string]interface{}
    if err := json.Unmarshal(output, &items); err != nil {
        return nil
    }

    software := make([]SoftwareEntry, 0, len(items))
    for _, item := range items {
        name, _ := item["DisplayName"].(string)
        version, _ := item["DisplayVersion"].(string)
        if name == "" {
            continue
        }
        software = append(software, SoftwareEntry{Name: name, Version: version})
    }
    return software
}

func collectMacInstalledSoftware() []SoftwareEntry {
    paths := []string{"/Applications", "/Applications/Utilities"}
    var software []SoftwareEntry
    for _, dir := range paths {
        entries, err := os.ReadDir(dir)
        if err != nil {
            continue
        }
        for _, entry := range entries {
            if entry.IsDir() && strings.HasSuffix(entry.Name(), ".app") {
                software = append(software, SoftwareEntry{Name: strings.TrimSuffix(entry.Name(), ".app")})
            }
        }
    }
    return software
}

func collectLinuxInstalledSoftware() []SoftwareEntry {
    output, err := exec.Command("bash", "-lc", "command -v dpkg-query >/dev/null 2>&1 && dpkg-query -W -f='${binary:Package}\t${Version}\n'").Output()
    if err == nil {
        lines := strings.Split(strings.TrimSpace(string(output)), "\n")
        software := make([]SoftwareEntry, 0, len(lines))
        for _, line := range lines {
            parts := strings.SplitN(line, "\t", 2)
            if len(parts) == 2 {
                software = append(software, SoftwareEntry{Name: parts[0], Version: parts[1]})
            }
        }
        return software
    }

    return nil
}

func parseValueOutput(output, key string) string {
    for _, line := range strings.Split(output, "\n") {
        if strings.HasPrefix(line, key+"=") {
            return strings.TrimSpace(strings.TrimPrefix(line, key+"="))
        }
    }
    return ""
}

func parseUint64(value string) uint64 {
    value = strings.TrimSpace(value)
    if value == "" {
        return 0
    }
    var result uint64
    fmt.Sscanf(value, "%d", &result)
    return result
}

func parseDiskUsageCSV(output string) (uint64, uint64) {
    rows := strings.Split(strings.TrimSpace(output), "\n")
    var total, free uint64
    for _, row := range rows {
        fields := strings.Split(row, ",")
        if len(fields) < 3 {
            continue
        }
        if fields[0] == "Node" || fields[0] == "" {
            continue
        }
        free = parseUint64(strings.TrimSpace(fields[1]))
        total = parseUint64(strings.TrimSpace(fields[2]))
        break
    }
    return total, free
}

func parseDFOutput(output string) (uint64, uint64) {
    parts := strings.Fields(strings.TrimSpace(output))
    if len(parts) < 5 {
        return 0, 0
    }
    total := parseUint64(parts[1]) * 1024
    free := parseUint64(parts[3]) * 1024
    return total, free
}

func uniqueStrings(items []string) []string {
    seen := make(map[string]struct{}, len(items))
    var unique []string
    for _, item := range items {
        if item == "" {
            continue
        }
        if _, ok := seen[item]; ok {
            continue
        }
        seen[item] = struct{}{}
        unique = append(unique, item)
    }
    return unique
}
