<?php

return [
    'api' => [
        'register_endpoint' => env('AGENT_API_REGISTER_ENDPOINT', '/api/agent/register'),
    ],

    'installers' => [
        'windows' => env('AGENT_INSTALLER_WINDOWS', 'https://example.com/agent-installer.exe'),
        'macos' => env('AGENT_INSTALLER_MACOS', 'https://example.com/agent-installer.pkg'),
        'linux' => env('AGENT_INSTALLER_LINUX', 'https://example.com/agent-install.sh'),
    ],

    'default_policy' => env('AGENT_DEFAULT_POLICY', 'Managed endpoint'),
    'recommended_cadence' => env('AGENT_RECOMMENDED_CADENCE', 'Every 5 minutes'),
    'api_key_placeholder' => env('AGENT_API_KEY_PLACEHOLDER', 'ENTER_API_KEY_HERE'),
];
