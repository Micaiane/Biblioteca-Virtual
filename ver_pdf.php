<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar PDF</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.min.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        #pdf-viewer-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start; /* Para garantir que as páginas comecem do topo */
            width: 100%;
            height: 100vh;
            overflow-y: scroll;
            border: 1px solid #ccc;
            padding: 20px;
        }
        .pdf-controls {
            display: flex;
            justify-content: space-between;
            background-color: #f0f0f0;
            padding: 10px;
        }
        .pdf-controls button {
            padding: 5px 10px;
        }
        canvas {
            display: block;
            margin: 10px auto; /* Centraliza horizontalmente */
            box-shadow: 0px 0px 8px rgba(0, 0, 0, 0.2); /* Adiciona uma sombra leve para destaque */
        }
    </style>
</head>
<body>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "instituto_IMPEN";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Busca o PDF do banco de dados
    $stmt = $conn->prepare("SELECT pdf FROM livros WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($pdf);
    $stmt->fetch();

    if ($pdf) {
        // Salva o PDF temporariamente para ser carregado pelo PDF.js
        $pdfPath = 'temp.pdf';
        file_put_contents($pdfPath, $pdf);
    } else {
        echo "PDF não encontrado.";
    }

    $stmt->close();
} else {
    echo "ID do livro não fornecido.";
}

$conn->close();
?>

<div class="pdf-controls">
    <button id="zoom-in">Aumentar Zoom (+)</button>
    <button id="zoom-out">Diminuir Zoom (-)</button>
</div>

<div id="pdf-viewer-container"></div>

<script>
    var url = '<?php echo $pdfPath; ?>'; // Caminho para o PDF temporário

    // Inicializa o PDF.js
    var pdfjsLib = window['pdfjs-dist/build/pdf'];
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.worker.min.js';  // PDF.js worker via CDN

    var pdfDoc = null,
        scale = 1.5,  // Zoom inicial
        container = document.getElementById('pdf-viewer-container');

    // Função para renderizar todas as páginas de uma vez (texto contínuo)
    function renderAllPages() {
        for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
            pdfDoc.getPage(pageNum).then(function(page) {
                var viewport = page.getViewport({ scale: scale });
                var canvas = document.createElement('canvas');
                var context = canvas.getContext('2d');
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                // Renderizando a página no canvas
                var renderContext = {
                    canvasContext: context,
                    viewport: viewport
                };
                page.render(renderContext);

                container.appendChild(canvas);
            });
        }
    }

    // Função para limpar o container e re-renderizar as páginas
    function reloadPages() {
        container.innerHTML = '';  // Limpa o conteúdo do container
        renderAllPages();          // Re-renderiza as páginas
    }

    // Controles de Zoom
    document.getElementById('zoom-in').addEventListener('click', function() {
        scale += 0.2;
        reloadPages();
    });

    document.getElementById('zoom-out').addEventListener('click', function() {
        if (scale > 0.5) {  // Impede o zoom de ser menor que 50%
            scale -= 0.2;
            reloadPages();
        }
    });

    // Carrega o PDF e renderiza todas as páginas
    pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
        pdfDoc = pdfDoc_;
        renderAllPages();  // Renderiza todas as páginas ao carregar
    });
</script>

</body>
</html>
