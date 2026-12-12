<?php
declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

if (!cove_installed()) {
    fwrite(STDERR, "FeedCove is not installed yet. Open the site in a browser and finish setup first.\n");
    exit(1);
}

$res = Feeds::refreshAllDue(40);
echo 'Updated ' . $res['feeds'] . ' feeds, ' . $res['added'] . " new stories.\n";
