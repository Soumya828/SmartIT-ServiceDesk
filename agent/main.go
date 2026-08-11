package main

import (
    "flag"
    "fmt"
    "os"
    "path/filepath"

    svcmanager "github.com/kardianos/service"
    "smartit-agent/api"
    "smartit-agent/config"
    "smartit-agent/logger"
    agentsvc "smartit-agent/service"
)

func main() {
    command := "run"
    if len(os.Args) > 1 {
        command = os.Args[1]
    }

    configPath := flag.String("config", "config.json", "Path to the agent configuration file")
    flag.Parse()

    absConfigPath, err := filepath.Abs(*configPath)
    if err != nil {
        fmt.Fprintf(os.Stderr, "failed to resolve config path: %v\n", err)
        os.Exit(1)
    }

    cfg, err := config.LoadConfig(absConfigPath)
    if err != nil {
        fmt.Fprintf(os.Stderr, "failed to load config: %v\n", err)
        os.Exit(1)
    }

    if cfg.ServerURL == "" {
        fmt.Fprintln(os.Stderr, "server_url must be configured in the config file")
        os.Exit(1)
    }

    loggerPath := filepath.Join(filepath.Dir(absConfigPath), "agent.log")
    logg, err := logger.NewLogger(loggerPath)
    if err != nil {
        fmt.Fprintf(os.Stderr, "failed to initialize logger: %v\n", err)
        os.Exit(1)
    }
    defer logg.Close()

    if err := cfg.EnsureAgentUUID(); err != nil {
        logg.Error("failed to ensure agent UUID", err)
        os.Exit(1)
    }

    if err := cfg.Save(absConfigPath); err != nil {
        logg.Error("failed to save updated config", err)
    }

    apiClient := api.NewClient(cfg.ServerURL, cfg.AgentToken, logg)
    program := agentsvc.NewProgram(cfg, apiClient, logg, absConfigPath)
    svcConfig := &svcmanager.Config{
        Name:        "smartit-agent",
        DisplayName: "SmartIT Endpoint Agent",
        Description: "Collects endpoint inventory and heartbeats for SmartIT ServiceDesk.",
    }

    svc, err := svcmanager.New(program, svcConfig)
    if err != nil {
        logg.Error("failed to initialize service manager", err)
        os.Exit(1)
    }

    switch command {
    case "install":
        if err := svc.Install(); err != nil {
            logg.Error("service install failed", err)
            os.Exit(1)
        }
        fmt.Println("service installed")
    case "uninstall":
        if err := svc.Uninstall(); err != nil {
            logg.Error("service uninstall failed", err)
            os.Exit(1)
        }
        fmt.Println("service uninstalled")
    case "start":
        if err := svc.Start(); err != nil {
            logg.Error("service start failed", err)
            os.Exit(1)
        }
        fmt.Println("service started")
    case "stop":
        if err := svc.Stop(); err != nil {
            logg.Error("service stop failed", err)
            os.Exit(1)
        }
        fmt.Println("service stopped")
    case "run":
        fmt.Println("running in foreground")
        if err := svcmanager.Debug(svcConfig.Name, program); err != nil {
            logg.Error("run foreground failed", err)
            os.Exit(1)
        }
    default:
        fmt.Fprintln(os.Stderr, "usage: agent.exe [install|uninstall|start|stop|run] [--config path]")
        os.Exit(1)
    }
}
