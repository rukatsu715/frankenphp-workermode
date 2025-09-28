<?php

require_once 'vendor/autoload.php';

use App\Application\MyApplication;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

if (!extension_loaded('frankenphp')) {
    die('FrankenPHP extension is not loaded');
}

// This code runs once when the worker starts
$app = new MyApplication();

// Define the request handler callback
$handler = function($connection) use ($app) {
    try {
        $response = $app->handle(Request::createFromGlobals());
        frankenphp_handle_response($connection, $response);
    } catch (\Throwable $e) {
        frankenphp_handle_response($connection, new Response('Error: ' . $e->getMessage(), 500));
    }
};

// Start handling requests
frankenphp_handle_request($handler);