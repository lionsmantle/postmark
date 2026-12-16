<?php

/**
 * List the servers on the account (requires the account token).
 *
 * Usage: php -f bin/list-servers.php
 */

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Servers\GetServersRequest;

require __DIR__ . '/../vendor/autoload.php';
$config = require __DIR__ . '/../config/config.php';

$postmark = new AccountConnector($config['accountkey'] ?? '');

$servers = $postmark->send(new GetServersRequest(['count' => 100, 'offset' => 0]))->json();
echo "{$servers['TotalCount']} server(s):\n";
foreach ($servers['Servers'] as $server) {
    echo "  #{$server['ID']} {$server['Name']} ({$server['DeliveryType']})\n";
}
