<?php
$files = [
    "1" => "sample1.pdf",
    "2" => "sample2.pdf"
];

$id = $_GET['id'] ?? '';

if (!isset($files[$id])) {
    http_response_code(404);
    exit("Invalid file");
}

$file = $files[$id];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Read PDF</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body oncontextmenu="return false;">

<div id="pdf-container">Loading PDF...</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<script>
const url = "pdf-proxy.php?file=<?php echo urlencode($file); ?>";

const pdfjsLib = window['pdfjs-dist/build/pdf'];
pdfjsLib.GlobalWorkerOptions.workerSrc =
  'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

const container = document.getElementById('pdf-container');

(async function () {
    try {
        const pdf = await pdfjsLib.getDocument(url).promise;

        container.innerHTML = "";

        for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
            const page = await pdf.getPage(pageNum);

            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');

            const viewport = page.getViewport({ scale: 1.5 });
            canvas.height = viewport.height;
            canvas.width = viewport.width;

            container.appendChild(canvas);

            await page.render({
                canvasContext: context,
                viewport: viewport
            }).promise;
        }

    } catch (err) {
        container.innerHTML = "<p>Failed to load PDF.</p>";
        console.error(err);
    }
})();

// Disable common shortcuts
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && ['c','s','p','u'].includes(e.key.toLowerCase())) {
        e.preventDefault();
    }
});
</script>

</body>
</html>