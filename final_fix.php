<?php
echo "Fixing all Filament resources...\n\n";

$files = glob('app/Filament/Admin/Resources/*.php');

foreach ($files as $file) {
    $content = file_get_contents($file);
    $changed = false;
    
    // 1. Fix namespace
    if (str_contains($content, 'namespace App\Filament\Resources;')) {
        $content = str_replace(
            'namespace App\Filament\Resources;',
            'namespace App\Filament\Admin\Resources;',
            $content
        );
        $changed = true;
        echo "Fixed namespace in: " . basename($file) . "\n";
    }
    
    // 2. Fix use statements for Pages and RelationManagers
    $basename = basename($file, '.php');
    
    // Fix Pages use
    $content = str_replace(
        "use App\\Filament\\Resources\\{$basename}\\Pages;",
        "use App\\Filament\\Admin\\Resources\\{$basename}\\Pages;",
        $content
    );
    
    // Fix RelationManagers use
    $content = str_replace(
        "use App\\Filament\\Resources\\{$basename}\\RelationManagers;",
        "use App\\Filament\\Admin\\Resources\\{$basename}\\RelationManagers;",
        $content
    );
    
    if ($changed) {
        file_put_contents($file, $content);
    }
}

// Also fix Page files
$pageFiles = glob('app/Filament/Admin/Resources/*/Pages/*.php');
foreach ($pageFiles as $file) {
    $content = file_get_contents($file);
    
    // Fix namespace in page files
    if (str_contains($content, 'namespace App\Filament\Resources')) {
        $content = str_replace(
            'namespace App\Filament\Resources',
            'namespace App\Filament\Admin\Resources',
            $content
        );
        file_put_contents($file, $content);
        echo "Fixed page: " . basename(dirname(dirname($file))) . "/Pages/" . basename($file) . "\n";
    }
}

echo "\n✅ All fixes applied!\n";
echo "Now run: composer dump-autoload\n";