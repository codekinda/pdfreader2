<?php
$files = [
    "1" => "sample1.pdf",
    "2" => "sample2.pdf"
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>PDF Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Available PDFs</h2>

<ul class="pdf-list">
<?php foreach ($files as $id => $file): ?>
    <li class="pdf-item">
        <a href="view.php?id=<?php echo $id; ?>">
            📄 <?php echo htmlspecialchars($file); ?>
        </a>
        <span>Click to open</span>
    </li>
<?php endforeach; ?>
</ul>

</body>
</html>