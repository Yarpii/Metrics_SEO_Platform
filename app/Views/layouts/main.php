<!DOCTYPE html>
<html lang="nl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Metrics Dynamics') ?></title>
    
    <!-- DaisyUI + Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <meta name="theme-color" content="#1d232a">
</head>

<body class="bg-base-200 flex flex-col min-h-screen">
    <?php include __DIR__ . '/header.php'; ?>

    <?php
        $isLoggedIn = !empty($_SESSION['user']);
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $noSidebarRoutes = ['/login', '/register', '/forgot', '/']; 
        $showSidebar = $isLoggedIn && !in_array($uri, $noSidebarRoutes, true);

        // 🔹 Detecteer of we op een full-width pagina zitten
        $isFullWidth = in_array($uri, ['/', '/home'], true);
    ?>

    <div class="flex flex-1">
        <?php if ($showSidebar): ?>
            <!-- Sidebar -->
            <aside class="w-64 bg-base-100 shadow-lg hidden lg:block">
                <div class="sticky top-0 p-4">
                    <?php include __DIR__ . '/sidebar.php'; ?>
                </div>
            </aside>
        <?php endif; ?>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col">
            <?php if ($isFullWidth): ?>
                <!-- 🔹 Geen container-wrapper voor homepagina -->
                <?= $content ?>
            <?php else: ?>
                <!-- 🔹 Standaard layout met container -->
                <div class="container mx-auto p-4 lg:p-8 flex-1">
                    <?= $content ?>
                </div>
            <?php endif; ?>

            <?php include __DIR__ . '/footer.php'; ?>
        </main>
    </div>

    <!-- Custom JS -->
    <?php if (!empty($autoJs)): ?>
        <?php foreach ($autoJs as $jsFile): ?>
            <script src="<?= htmlspecialchars($jsFile) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
