<?php

function scanFolder($path)
{
    $files = scandir($path);

    foreach ($files as $file) {
        if ($file == "." || $file == "..") {
            continue;
        }

        $fullPath = $path . DIRECTORY_SEPARATOR . $file;

        if (is_dir($fullPath)) {
            echo "Folder: $file<br>";
            scanFolder($fullPath); 
        } else {
            echo "File: $file<br>";
        }
    }
}

?>
