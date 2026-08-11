<?php

it('renders the main ITSM and ITAM placeholder pages', function () {
    $routes = [
        '/dashboard',
        '/users',
        '/assets',
        '/tickets',
        '/agents',
        '/software',
        '/hardware',
        '/automation-rules',
        '/reports',
        '/settings',
    ];

    foreach ($routes as $route) {
        $this->get($route)->assertStatus(200);
    }
});
