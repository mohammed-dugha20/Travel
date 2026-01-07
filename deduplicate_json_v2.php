<?php

$files = ['lang/ar.json', 'lang/km.json'];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        // json_decode handles duplicates by taking the last occurrence
        $json = json_decode($content, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            // Encode back to JSON with pretty print and unescaped unicode
            $cleaned = json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            file_put_contents($file, $cleaned);
            echo "Cleaned $file\n";
        } else {
            echo "Error decoding $file: " . json_last_error_msg() . "\n";
        }
    }
}
