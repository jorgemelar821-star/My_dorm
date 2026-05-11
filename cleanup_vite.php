<?php
$file = __DIR__ . '/public/hot';
if (file_exists($file)) {
    unlink($file);
    echo "Deleted hot file successfully.";
} else {
    echo "Hot file does not exist.";
}
