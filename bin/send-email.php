<?php

/**
 * Send a single email.
 *
 * Usage: php -f bin/send-email.php -- <from> <to> <subject> [text body]
 */

declare(strict_types=1);

use LionsMantle\Postmark\Requests\Email\SendEmailRequest;
use LionsMantle\Postmark\ServerConnector;
use Saloon\Exceptions\Request\RequestException;

require __DIR__ . '/../vendor/autoload.php';
$config = require __DIR__ . '/../config/config.php';

[, $from, $to, $subject] = $argv + [null, null, null, null];
$body = $argv[4] ?? 'Hello from Postmark.';

if (!$from || !$to || !$subject) {
    fwrite(STDERR, "Usage: php -f bin/send-email.php -- <from> <to> <subject> [text body]\n");
    exit(1);
}

$postmark = new ServerConnector($config['apikey']);

try {
    $response = $postmark->send(new SendEmailRequest([
        'From' => $from,
        'To' => $to,
        'Subject' => $subject,
        'TextBody' => $body,
        'MessageStream' => 'outbound',
    ]));
} catch (RequestException $e) {
    $error = $e->getResponse()->json();
    fwrite(STDERR, sprintf("Error %s: %s\n", $error['ErrorCode'] ?? '?', $error['Message'] ?? $e->getMessage()));
    exit(1);
}

$result = $response->json();
echo "Sent. MessageID: {$result['MessageID']} at {$result['SubmittedAt']}\n";
