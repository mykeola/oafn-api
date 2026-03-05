<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\Modules\Membership\Models\MemberProfile::firstOrCreate([
    'user_id' => 1
], [
    'organization_name' => 'Michael Oladimeji Farms',
    'role' => 'farmer',
    'state' => 'FCT',
    'lga' => 'Kuje',
    'certification_status' => 'in_conversion',
]);
