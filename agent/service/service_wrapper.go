package service

import (
    "context"
    "sync"

    "github.com/kardianos/service"
    "smartit-agent/api"
    "smartit-agent/config"
    "smartit-agent/logger"
)

type Program struct {
    cfg     *config.Config
    client  *api.Client
    logg    *logger.Logger
    cfgPath string
    cancel  context.CancelFunc
    done    chan struct{}
    once    sync.Once
}

func NewProgram(cfg *config.Config, client *api.Client, logg *logger.Logger, cfgPath string) *Program {
    return &Program{cfg: cfg, client: client, logg: logg, cfgPath: cfgPath}
}

func (p *Program) Start(_ service.Service) error {
    p.done = make(chan struct{})
    ctx, cancel := context.WithCancel(context.Background())
    p.cancel = cancel

    go func() {
        defer close(p.done)
        if err := Run(ctx, p.cfg, p.client, p.logg, p.cfgPath); err != nil {
            p.logg.Error("service runtime error", err)
        }
    }()

    return nil
}

func (p *Program) Stop(_ service.Service) error {
    p.once.Do(func() {
        if p.cancel != nil {
            p.cancel()
        }
    })
    if p.done != nil {
        <-p.done
    }
    return nil
}
