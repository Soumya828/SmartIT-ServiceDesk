<?php

it('allows problem routes to fall back to dashboard and ticket permissions', function () {
    $routesFile = file_get_contents(__DIR__.'/../../routes/web.php');

    expect($routesFile)->toContain("permission:problems.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view")
        ->and($routesFile)->toContain("permission:problems.manage|tickets.manage|dashboard.view");
});
