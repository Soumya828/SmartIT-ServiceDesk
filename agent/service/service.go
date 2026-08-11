package service

import (
    "context"
    "fmt"
    "time"

    "smartit-agent/api"
    "smartit-agent/config"
    "smartit-agent/collector"
    "smartit-agent/logger"
)

func Run(ctx context.Context, cfg *config.Config, client *api.Client, logg *logger.Logger, configPath string) error {
    inventory := collector.CollectInventory(cfg.AgentUUID)

    if cfg.AgentToken == "" {
        logg.Info("registering agent with server")
        token, err := client.RegisterAgent(inventory)
        if err != nil {
            logg.Error("agent registration failed", err)
        } else {
            cfg.AgentToken = token
            if err := cfg.Save(configPath); err != nil {
                logg.Error("failed to save updated config", err)
            }
            client = api.NewClient(cfg.ServerURL, cfg.AgentToken, logg)
        }
    }

    if err := client.SendInventory(inventory); err != nil {
        logg.Error("inventory sync failed", err)
    } else {
        logg.Info("inventory sync completed")
    }

    if err := client.SendHeartbeat(cfg.AgentUUID); err != nil {
        logg.Error("heartbeat failed", err)
    } else {
        logg.Info("heartbeat sent")
    }

    syncTicker := time.NewTicker(time.Duration(cfg.SyncIntervalMinutes) * time.Minute)
    heartbeatTicker := time.NewTicker(time.Duration(cfg.HeartbeatIntervalMinutes) * time.Minute)
    defer syncTicker.Stop()
    defer heartbeatTicker.Stop()

    for {
        select {
        case <-ctx.Done():
            return nil
        case <-syncTicker.C:
            inventory := collector.CollectInventory(cfg.AgentUUID)
            if err := client.SendInventory(inventory); err != nil {
                logg.Error("inventory sync failed", err)
            } else {
                logg.Info("inventory sync completed")
            }
        case <-heartbeatTicker.C:
            if err := client.SendHeartbeat(cfg.AgentUUID); err != nil {
                logg.Error("heartbeat failed", err)
            } else {
                logg.Info("heartbeat sent")
            }
        }
    }
}
