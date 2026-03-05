<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$request = Illuminate\Http\Request::create('/api/v1/support', 'POST', [
    'name' => 'John Test',
    'email' => 'john@test.com',
    'subject' => 'Help needed',
    'message' => 'This is a test message.'
]);

$response = $app->handle($request);
echo $response->getContent();
