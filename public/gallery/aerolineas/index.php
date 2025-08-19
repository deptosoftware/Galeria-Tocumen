<?php
session_start();

// Código de acceso esperado
$accessCode = "TOKUMEN25";

// Verificar acceso
if (!isset($_SESSION['access_granted']) || $_SESSION['access_granted'] !== true) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['code'])) {
        if (trim($_POST['code']) === $accessCode) {
            $_SESSION['access_granted'] = true;
        } else {
            $error = "Código incorrecto.";
        }
    }

    if (!isset($_SESSION['access_granted']) || $_SESSION['access_granted'] !== true):
?>
        <!DOCTYPE html>
        <html lang="es">

        <head>
            <meta charset="UTF-8">
            <title>Acceso Restringido</title>
            <style>
                body {
                    font-family: sans-serif;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    height: 100vh;
                    background: #f5f5f5;
                }

                .login-box {
                    background: white;
                    padding: 2rem;
                    border-radius: 8px;
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                    text-align: center;
                }

                input {
                    padding: 8px;
                    font-size: 1rem;
                    width: 200px;
                }

                button {
                    margin-top: 10px;
                    padding: 8px 16px;
                    font-size: 1rem;
                    cursor: pointer;
                }

                .error {
                    color: red;
                    margin-top: 10px;
                }
            </style>
        </head>

        <body>
            <div class="login-box">
                <h2>Acceso restringido</h2>
                <p>Por favor ingresa el código de acceso:</p>
                <form method="POST">
                    <input type="text" name="code" placeholder="Código de acceso" required>
                    <br>
                    <button type="submit">Ingresar</button>
                </form>
                <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
            </div>
        </body>

        </html>
<?php
        exit;
    endif;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$files = scandir(__DIR__);
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];

function is_image($file, $allowed_extensions)
{
    return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), $allowed_extensions);
}

$files = array_filter($files, function ($file) use ($allowed_extensions) {
    return is_image($file, $allowed_extensions);
});

usort($files, function ($a, $b) {
    return strnatcasecmp($a, $b); // Orden alfabético natural, insensible a mayúsculas
});
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Logos de Aeropuertos</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 2rem;
            background: #f9f9f9;
            color: #111;
            margin: 0;
            box-sizing: border-box;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .card img {
            max-height: 80px;
            max-width: 100%;
            object-fit: contain;
            cursor: pointer;
            display: block;
            margin: 0 auto;
        }

        .copy-btn,
        .download-btn {
            position: absolute;
            top: 8px;
            padding: 4px 6px;
            font-size: 14px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            background: #eee;
        }

        .copy-btn {
            right: 8px;
        }

        .download-btn {
            right: 40px;
            text-decoration: none;
            color: black;
        }

        .copy-btn:hover,
        .download-btn:hover {
            background: #ddd;
        }

        #modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        #modal img {
            max-width: 90vw;
            max-height: 90vh;
            border: 5px solid white;
            border-radius: 8px;
        }

        input[type="text"] {
            padding: 6px 10px;
            font-size: 14px;
            width: 200px;
            margin-bottom: 1rem;
        }

        .logout {
            position: fixed;
            top: 10px;
            right: 20px;
            font-size: 14px;
            text-decoration: none;
            background: #ddd;
            padding: 5px 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <a class="logout" href="?logout=true">Cerrar sesión</a>
    <h1>Logos de Aeropuertos</h1>
    <div class="top-bar">
        <input type="text" id="search" placeholder="Buscar logo..." oninput="filterImages()">
    </div>

    <div class="grid" id="imageGrid">
        <?php foreach ($files as $file): ?>
            <?php if (is_image($file, $allowed_extensions)):
                $url = htmlspecialchars($file);
                $size = filesize($file);
                $size_kb = round($size / 1024, 1);
                $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $full_url = $scheme . '://' . $_SERVER['HTTP_HOST']
                    . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/' . $url;
            ?>
                <div class="card">
                    <img src="<?= $url ?>" alt="<?= $url ?>" onclick="openModal('<?= $url ?>')">
                    <a href="<?= $url ?>" download class="download-btn">⬇️</a>
                    <button class="copy-btn" onclick="copyToClipboard('<?= $full_url ?>')">📋</button>
                    <div style="margin-top: 8px; font-size: 12px; word-break: break-word;">
                        <?= $file ?><br><small><?= $size_kb ?> KB</small>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <!-- Modal -->
    <div id="modal" onclick="closeModal()">
        <img id="modal-img" src="" alt="Vista ampliada">
    </div>

    <script>
        function copyToClipboard(url) {
            navigator.clipboard.writeText(url).then(() => {
                alert("Copiado al portapapeles:\n" + url);
            });
        }

        function openModal(src) {
            document.getElementById('modal-img').src = src;
            document.getElementById('modal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('modal').style.display = 'none';
        }

        function filterImages() {
            const query = document.getElementById('search').value.toLowerCase();
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                const name = card.innerText.toLowerCase();
                card.style.display = name.includes(query) ? '' : 'none';
            });
        }
    </script>
</body>

</html>