@extends('layouts.app')
@section('title', 'Agent deployment')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Agent installation</div>
        <h1>Deployment</h1>
        <p>Distribute the agent installer and connect new endpoints to SmartIT service desk.</p>
    </div>
</div>

<div class="report-paper">
    <div class="panel-header">
        <div>
            <strong class="panel-title">Setup instructions</strong>
            <p class="text-muted">Copy the deployment commands for Windows, macOS, or Linux machines.</p>
        </div>
    </div>

    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h3 class="mb-0">Windows</h3>
            <button type="button" class="btn btn-sm btn-outline-secondary copy-command-button" data-copy-target="windows-command">Copy</button>
        </div>
        <pre id="windows-command" class="p-3 bg-light rounded">powershell -NoProfile -ExecutionPolicy Bypass -Command "Invoke-WebRequest -Uri '{{ config('agent.installers.windows') }}' -OutFile 'C:\agent-installer.exe'; Start-Process 'C:\agent-installer.exe' -ArgumentList '/silent' -Wait"</pre>
    </div>

    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h3 class="mb-0">macOS</h3>
            <button type="button" class="btn btn-sm btn-outline-secondary copy-command-button" data-copy-target="macos-command">Copy</button>
        </div>
        <pre id="macos-command" class="p-3 bg-light rounded">curl -o /tmp/agent-installer.pkg {{ config('agent.installers.macos') }} && sudo installer -pkg /tmp/agent-installer.pkg -target /</pre>
    </div>

    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h3 class="mb-0">Linux</h3>
            <button type="button" class="btn btn-sm btn-outline-secondary copy-command-button" data-copy-target="linux-command">Copy</button>
        </div>
        <pre id="linux-command" class="p-3 bg-light rounded">curl -fsSL {{ config('agent.installers.linux') }} | sudo bash</pre>
    </div>

    <div class="report-paper" style="margin-top:22px;">
        <div class="panel-header">
            <div>
                <strong class="panel-title">Configuration</strong>
                <p class="text-muted">Use these settings to register an agent with your environment.</p>
            </div>
        </div>
        <table class="agent-info-table">
            <tr><th>Server URL</th><td>{{ config('app.url') }}{{ config('agent.api.register_endpoint') }}</td></tr>
            <tr><th>API key</th><td><code>{{ config('agent.api_key_placeholder') }}</code></td></tr>
            <tr><th>Default policy</th><td>{{ config('agent.default_policy') }}</td></tr>
            <tr><th>Recommended cadence</th><td>{{ config('agent.recommended_cadence') }}</td></tr>
        </table>
    </div>
</div>
@endsection