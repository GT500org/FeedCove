<?php
declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

if (!cove_preview()) {
    fwrite(STDERR, "This command is only for the built-in demonstration. Do not run it on a real site.\n");
    exit(1);
}

if (!cove_installed()) {
    Installer::preview();
    echo "Installed the preview library.\n";
} else {
    echo "Already installed.\n";
}
