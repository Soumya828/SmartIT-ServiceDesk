package logger

import (
    "log"
    "os"
    "sync"
)

type Logger struct {
    file *os.File
    mu   sync.Mutex
    log  *log.Logger
}

func NewLogger(path string) (*Logger, error) {
    file, err := os.OpenFile(path, os.O_CREATE|os.O_APPEND|os.O_WRONLY, 0o600)
    if err != nil {
        return nil, err
    }

    return &Logger{
        file: file,
        log:  log.New(file, "[agent] ", log.LstdFlags|log.Lmsgprefix),
    }, nil
}

func (l *Logger) Info(message string) {
    l.mu.Lock()
    defer l.mu.Unlock()
    l.log.Printf("INFO: %s", message)
}

func (l *Logger) Error(message string, err error) {
    l.mu.Lock()
    defer l.mu.Unlock()
    if err != nil {
        l.log.Printf("ERROR: %s: %v", message, err)
        return
    }
    l.log.Printf("ERROR: %s", message)
}

func (l *Logger) Close() error {
    l.mu.Lock()
    defer l.mu.Unlock()
    if l.file == nil {
        return nil
    }
    return l.file.Close()
}
