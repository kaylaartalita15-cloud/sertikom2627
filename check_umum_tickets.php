<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Ticket;

echo "Tiket umum count: " . Ticket::where('type', 'umum')->where('is_active', true)->count() . "\n";
foreach (Ticket::where('type', 'umum')->get() as $t) {
    echo "- id: {$t->id}, name: {$t->name}, price: {$t->price}, active: {$t->is_active}\n";
}
