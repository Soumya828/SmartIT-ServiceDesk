<?php

it('gives the change create route a fallback to ticket management access', function () {
    $route = app('router')->getRoutes()->getByName('changes.create');

    expect($route->gatherMiddleware())->toContain('permission:changes.manage|tickets.manage');
});
