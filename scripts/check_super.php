<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$u = User::where('email', 'super@example.com')->with('role')->first();
if (!$u) {
    echo "NO_USER\n";
    exit;
}
echo "USER:" . $u->email . "\n";
echo "ROLE:" . ($u->role?->name ?? 'NO_ROLE') . "\n";
