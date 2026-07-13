<?php
// Quick GD Extension Test

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>GD Extension Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: #059669; background: #d1fae5; padding: 15px; border-radius: 8px; margin: 20px 0; }
        .error { color: #dc2626; background: #fee2e2; padding: 15px; border-radius: 8px; margin: 20px 0; }
        .info { color: #2563eb; background: #dbeafe; padding: 15px; border-radius: 8px; margin: 20px 0; }
        h1 { color: #1f2937; }
        h2 { color: #374151; margin-top: 30px; }
        pre { background: #f3f4f6; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .status { font-weight: bold; font-size: 18px; }
    </style>
</head>
<body>
    <h1>🧪 GD Extension Test</h1>
    
    <?php if (extension_loaded('gd')): ?>
        <div class="success">
            <p class="status">✅ GD Extension is ENABLED</p>
            <p>Image processing tools will work!</p>
        </div>
        
        <h2>GD Information:</h2>
        <pre><?php
        $gd_info = gd_info();
        foreach ($gd_info as $key => $value) {
            echo $key . ': ' . (is_bool($value) ? ($value ? 'Yes' : 'No') : $value) . "\n";
        }
        ?></pre>
        
        <h2>Supported Image Formats:</h2>
        <ul>
            <li>JPEG: <?php echo function_exists('imagecreatefromjpeg') ? '✅ Yes' : '❌ No'; ?></li>
            <li>PNG: <?php echo function_exists('imagecreatefrompng') ? '✅ Yes' : '❌ No'; ?></li>
            <li>GIF: <?php echo function_exists('imagecreatefromgif') ? '✅ Yes' : '❌ No'; ?></li>
            <li>WebP: <?php echo function_exists('imagecreatefromwebp') ? '✅ Yes' : '❌ No'; ?></li>
        </ul>
        
        <div class="success">
            <p><strong>Next step:</strong> Go back and test your image tools!</p>
            <p><a href="http://127.0.0.1:8000/image-tools/image-compressor" style="color: #059669;">→ Try Image Compressor</a></p>
        </div>
        
    <?php else: ?>
        <div class="error">
            <p class="status">❌ GD Extension is NOT ENABLED</p>
            <p>Image processing tools will NOT work until GD is enabled.</p>
        </div>
        
        <div class="info">
            <h2>How to Fix:</h2>
            <ol>
                <li>Open <code>C:\xampp\php\php.ini</code></li>
                <li>Find the line: <code>;extension=gd</code></li>
                <li>Remove the semicolon: <code>extension=gd</code></li>
                <li>Save the file</li>
                <li>Restart Apache in XAMPP Control Panel</li>
                <li>Refresh this page to verify</li>
            </ol>
        </div>
        
        <h2>PHP Information:</h2>
        <pre><?php
        echo "PHP Version: " . PHP_VERSION . "\n";
        echo "PHP Configuration File: " . php_ini_loaded_file() . "\n";
        echo "\nLoaded Extensions:\n";
        $extensions = get_loaded_extensions();
        sort($extensions);
        foreach ($extensions as $ext) {
            echo "  - " . $ext . "\n";
        }
        ?></pre>
    <?php endif; ?>
    
    <hr style="margin: 40px 0;">
    <p style="color: #6b7280; font-size: 14px;">
        After enabling GD and restarting Apache, refresh this page to verify the change.
    </p>
</body>
</html>
