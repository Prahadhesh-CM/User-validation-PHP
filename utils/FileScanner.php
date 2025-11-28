<?php

namespace Utils;

class FileScanner
{
    public static function scanFolder(string $path, int $level = 0): void
    {
        // Show root folder at first call
        if ($level === 0) {
            echo "<div style='margin-top:10px;'><b>📁 Root Folder:</b> $path</div><br>";
        }

        $items = scandir($path);
        if (!$items) return;

        foreach ($items as $item) {
            if ($item === "." || $item === "..") continue;

            $fullPath = $path . DIRECTORY_SEPARATOR . $item;

            // Indentation
            $indent = str_repeat("&nbsp;&nbsp;&nbsp;&nbsp;", $level + 1);

            if (is_dir($fullPath)) {
                echo "<div>{$indent}📁 <b>Folder:</b> $fullPath</div>";
                self::scanFolder($fullPath, $level + 1);
            } else {
                echo "<div>{$indent}📄 <b>File:</b> $fullPath</div>";
            }
        }

        echo "<br>";
    }
}
