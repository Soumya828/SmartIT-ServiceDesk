package config

import (
    "crypto/rand"
    "encoding/binary"
    "encoding/json"
    "fmt"
    "os"
)

type Config struct {
    ServerURL               string `json:"server_url"`
    AgentUUID               string `json:"agent_uuid"`
    AgentToken              string `json:"agent_token"`
    SyncIntervalMinutes     int    `json:"sync_interval_minutes"`
    HeartbeatIntervalMinutes int   `json:"heartbeat_interval_minutes"`
}

func LoadConfig(path string) (*Config, error) {
    data, err := os.ReadFile(path)
    if err != nil {
        if os.IsNotExist(err) {
            return &Config{SyncIntervalMinutes: 30, HeartbeatIntervalMinutes: 5}, nil
        }
        return nil, fmt.Errorf("read config: %w", err)
    }

    var cfg Config
    if err := json.Unmarshal(data, &cfg); err != nil {
        return nil, fmt.Errorf("parse config: %w", err)
    }

    if cfg.SyncIntervalMinutes <= 0 {
        cfg.SyncIntervalMinutes = 30
    }
    if cfg.HeartbeatIntervalMinutes <= 0 {
        cfg.HeartbeatIntervalMinutes = 5
    }

    return &cfg, nil
}

func (c *Config) Save(path string) error {
    data, err := json.MarshalIndent(c, "", "  ")
    if err != nil {
        return fmt.Errorf("marshal config: %w", err)
    }
    if err := os.WriteFile(path, data, 0o600); err != nil {
        return fmt.Errorf("write config: %w", err)
    }
    return nil
}

func (c *Config) EnsureAgentUUID() error {
    if c.AgentUUID != "" {
        return nil
    }

    uuid, err := GenerateUUID()
    if err != nil {
        return err
    }
    c.AgentUUID = uuid
    return nil
}

func GenerateUUID() (string, error) {
    data := make([]byte, 16)
    if _, err := rand.Read(data); err != nil {
        return "", fmt.Errorf("generate uuid: %w", err)
    }

    data[6] = (data[6] & 0x0f) | 0x40
    data[8] = (data[8] & 0x3f) | 0x80

    return formatUUID(data), nil
}

func formatUUID(data []byte) string {
    return fmt.Sprintf("%08x-%04x-%04x-%04x-%012x",
        binary.BigEndian.Uint32(data[0:4]),
        binary.BigEndian.Uint16(data[4:6]),
        binary.BigEndian.Uint16(data[6:8]),
        binary.BigEndian.Uint16(data[8:10]),
        binary.BigEndian.Uint64(append([]byte{0, 0}, data[10:16]...)),
    )
}
