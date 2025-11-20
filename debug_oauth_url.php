<?php
// Small local script to print the Socialite redirect URL for Google without running web server.
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Use stateless() to avoid session dependency when running from CLI
    $response = Laravel\Socialite\Facades\Socialite::driver('google')->stateless()->redirect();
    $url = method_exists($response, 'getTargetUrl') ? $response->getTargetUrl() : (string) $response;
    echo json_encode(['url' => $url]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
