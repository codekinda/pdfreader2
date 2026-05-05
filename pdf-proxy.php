<?php

$allowed = ["sample1.pdf", "sample2.pdf"];

$file = $_GET['file'] ?? '';

// prevent path tricks
$file = basename($file);

if (!in_array($file, $allowed)) {
    http_response_code(403);
    exit("Access denied");
}

$path = __DIR__ . "/pdf/" . $file;

if (!file_exists($path)) {
    http_response_code(404);
    exit("File not found");
}

header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=\"$file\"");
readfile($path);
exit;