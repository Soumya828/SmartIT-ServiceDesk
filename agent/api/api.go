package api

import (
    "bytes"
    "encoding/json"
    "fmt"
    "net/http"
    "strings"
    "time"

    "smartit-agent/collector"
    "smartit-agent/logger"
)

type Client struct {
    baseURL string
    token   string
    http    *http.Client
    logger  *logger.Logger
}

type registerResponse struct {
    AgentToken string `json:"agent_token"`
}

type requestError struct {
    StatusCode int
    Body       string
}

func (e *requestError) Error() string {
    return fmt.Sprintf("request failed with status %d: %s", e.StatusCode, e.Body)
}

func NewClient(serverURL, token string, logg *logger.Logger) *Client {
    return &Client{
        baseURL: strings.TrimRight(serverURL, "/"),
        token:   token,
        http: &http.Client{
            Timeout: 20 * time.Second,
        },
        logger: logg,
    }
}

func (c *Client) RegisterAgent(inventory collector.Inventory) (string, error) {
    endpoint := c.baseURL + "/api/agent/register"
    payload := map[string]any{
        "agent_uuid": inventory.AgentUUID,
        "hostname":   inventory.Hostname,
        "os_name":    inventory.OSName,
        "os_version": inventory.OSVersion,
        "cpu_model":  inventory.CPUModel,
        "cpu_count":  inventory.CPUCount,
        "metadata": map[string]any{
            "ip_addresses":  inventory.IPAddresses,
            "mac_addresses": inventory.MACAddresses,
        },
    }
    var result registerResponse
    if err := c.postJSON(endpoint, payload, &result, false); err != nil {
        return "", err
    }
    return result.AgentToken, nil
}

func (c *Client) SendInventory(inventory collector.Inventory) error {
    endpoint := c.baseURL + "/api/agent/inventory-sync"
    payload := map[string]any{
        "agent_uuid":        inventory.AgentUUID,
        "hostname":          inventory.Hostname,
        "os_name":           inventory.OSName,
        "os_version":        inventory.OSVersion,
        "cpu_model":         inventory.CPUModel,
        "cpu_count":         inventory.CPUCount,
        "total_ram_bytes":   inventory.TotalRAMBytes,
        "disk_total_bytes":  inventory.DiskTotalBytes,
        "disk_free_bytes":   inventory.DiskFreeBytes,
        "ip_addresses":      inventory.IPAddresses,
        "mac_addresses":     inventory.MACAddresses,
        "installed_software": inventory.InstalledSoftware,
    }
    return c.postJSON(endpoint, payload, nil, true)
}

func (c *Client) SendHeartbeat(agentUUID string) error {
    endpoint := c.baseURL + "/api/agent/heartbeat"
    payload := map[string]any{
        "agent_uuid": agentUUID,
        "timestamp":  time.Now().UTC().Format(time.RFC3339),
    }
    return c.postJSON(endpoint, payload, nil, true)
}

func (c *Client) postJSON(url string, payload any, out any, useToken bool) error {
    body, err := json.Marshal(payload)
    if err != nil {
        return fmt.Errorf("marshal payload: %w", err)
    }

    req, err := http.NewRequest(http.MethodPost, url, bytes.NewReader(body))
    if err != nil {
        return fmt.Errorf("create request: %w", err)
    }
    req.Header.Set("Content-Type", "application/json")
    if useToken && c.token != "" {
        req.Header.Set("Authorization", "Bearer "+c.token)
    }

    resp, err := c.http.Do(req)
    if err != nil {
        return fmt.Errorf("request failed: %w", err)
    }
    defer resp.Body.Close()

    if resp.StatusCode < 200 || resp.StatusCode >= 300 {
        var respBody bytes.Buffer
        _, _ = respBody.ReadFrom(resp.Body)
        return &requestError{StatusCode: resp.StatusCode, Body: respBody.String()}
    }

    if out != nil {
        if err := json.NewDecoder(resp.Body).Decode(out); err != nil {
            return fmt.Errorf("decode response: %w", err)
        }
    }
    return nil
}
