<?php

$controllersDir = __DIR__.'/app/Http/Controllers';
$files = glob($controllersDir.'/*Controller.php');

foreach ($files as $file) {
    if (in_array(basename($file), ['ApiController.php', 'Controller.php', 'AuthController.php', 'DashboardController.php', 'ReportController.php'])) {
        continue;
    }

    $content = file_get_contents($file);

    // Replace basic dynamic filtering comment with applyFilters call
    $search = <<<'PHP'
        $query = {MODEL}::query();
        
        // Basic dynamic filtering example
        if ($request->has('search')) {
            // Add specific search logic here or use a trait
        }
PHP;

    // We can just use a regex
    $content = preg_replace(
        '/(\$query\s*=\s*[a-zA-Z0-9_]+::query\(\);)\s*\/\/\s*Basic dynamic filtering example.*?\}/s',
        '$1\n        $query = $this->applyFilters($query, $request);',
        $content
    );

    file_put_contents($file, $content);
}

echo "Updated controllers with applyFilters.\n";
