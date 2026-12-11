<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Santri Fund</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">  
</head>
<body>

    <?php include "koneksi.php"; ?>
    
    <header class="container-fluid p-3 pxw-4" style="background-color: #EAE4F4;">

        <div class="d-flex justify-content-between align-items-center">

            <h1 style="color: #594875;"> Santri Fund </h1>

            <nav class="d-flex gap-4">
                <a href="index.php?page=home" class="text-decoration-none" style="color: #594875;">Home</a>
                <a href="index.php?page=tentang" class="text-decoration-none" style="color: #594875;">About</a>
                <a href="index.php?page=kontak" class="text-decoration-none" style="color: #594875;">Contact</a>
            </nav>
        
        </div>

    </header>

    <main> 
        <?php
        
        $page = isset($_GET['page']) ? $_GET['page'] : 'home';

        $allowed_pages = ['home', 'tentang', 'kontak'];

        if (in_array($page, $allowed_pages) && file_exists("pages/$page.php")) {
            include "pages/$page.php";
        } else {
            include "pages/404.php";
        }
        ?>
    </main>

    <footer>
        <p>&copy; 2024 Santri Fund. All rights reserved.</p>
    </footer>
</body>
</html>