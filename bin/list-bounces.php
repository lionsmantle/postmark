<?php

/**
 * Show delivery stats and the most recent bounces.
 *
 * Usage: php -f bin/list-bounces.php -- [count]
 */

declare(strict_types=1);

use LionsMantle\Postmark\Requests\Bounces\GetBouncesRequest;
use LionsMantle\Postmark\Requests\Bounces\GetDeliveryStatsRequest;
use LionsMantle\Postmark\ServerConnector;

require __DIR__ . '/../vendor/autoload.php';
$config = require __DIR__ . '/../config/config.php';

$count = (int) ($argv[1] ?? 10);
$postmark = new ServerConnector($config['apikey']);

$stats = $postmark->send(new GetDeliveryStatsRequest())->json();
echo "Inactive addresses: {$stats['InactiveMails']}\n";
foreach ($stats['Bounces'] as $type) {
    echo "  {$type['Name']}: {$type['Count']}\n";
}

$bounces = $postmark->send(new GetBouncesRequest(['count' => $count, 'offset' => 0]))->json();
echo "\nLatest {$count} of {$bounces['TotalCount']} bounces:\n";
foreach ($bounces['Bounces'] as $bounce) {
    echo "  [{$bounce['BouncedAt']}] {$bounce['Email']} — {$bounce['Type']}" . ($bounce['Inactive'] ? ' (inactive)' : '') . "\n";
}
