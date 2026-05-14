<?php

$controllersDir = __DIR__.'/app/Http/Controllers';
$files = glob($controllersDir.'/*Controller.php');

foreach ($files as $file) {
    if (in_array(basename($file), ['ApiController.php', 'Controller.php', 'AuthController.php', 'DashboardController.php', 'ReportController.php'])) {
        continue;
    }

    $content = file_get_contents($file);
    $content = str_replace('\n', "\n", $content);
    file_put_contents($file, $content);
}

echo "Fixed \\n in controllers.\n";
