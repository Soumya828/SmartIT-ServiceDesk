<?php

it('registers the expected middleware aliases for the web routes', function () {
    $kernel = app(\Illuminate\Contracts\Http\Kernel::class);

    expect($kernel->getMiddlewareAliases()['set.tenant'])->toBe(
        App\Http\Middleware\SetTenantFromRequest::class
    );

    expect($kernel->getMiddlewareAliases()['force.https'])->toBe(
        App\Http\Middleware\ForceHttps::class
    );
});
