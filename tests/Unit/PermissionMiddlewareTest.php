<?php

use App\Http\Middleware\PermissionMiddleware;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

it('allows access when the user has ticket management permission', function () {
    $user = Mockery::mock(User::class)->makePartial();
    $user->shouldReceive('hasPermissionTo')
        ->with('changes.manage')
        ->andReturn(false);
    $user->shouldReceive('hasPermissionTo')
        ->with('tickets.manage')
        ->andReturn(true);

    $request = Request::create('/changes/create', 'GET');
    $request->setUserResolver(fn () => $user);

    $middleware = new PermissionMiddleware();
    $response = $middleware->handle($request, fn () => new Response('ok'), 'changes.manage|tickets.manage');

    expect($response->getContent())->toBe('ok');
});
