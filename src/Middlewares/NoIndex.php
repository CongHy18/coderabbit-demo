<?php

namespace NASANICORE\Middlewares;

use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;

class NoIndex implements IMiddleware
{
    public function handle(Request $request): void
    {
        header('X-Robots-Tag: noindex, nofollow');
    }
}
