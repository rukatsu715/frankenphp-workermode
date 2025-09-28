<?php

namespace App\Application;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class MyApplication
{
    public function handle(Request $request): Response
    {
        return new Response(
            'Hello from FrankenPHP Worker Mode!',
            200,
            ['Content-Type' => 'text/html']
        );
    }
}