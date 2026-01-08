<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Student App</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="wrap header-inner">
        <div class="brand-wrap">
            <div class="logo" aria-hidden>
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="6" fill="#fff"/><path d="M6 8h12M6 12h12M6 16h8" stroke="#2563eb" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <h1 class="brand">Student Manager</h1>
        </div>
        <nav class="nav">
            <a class="nav-link" href="?page=index">Students</a>
            <a class="nav-link" href="?page=create">Add Student</a>
        </nav>
    </div>
</header>
<main class="wrap main-card">
    <?php echo $__env->yieldContent('content'); ?>
</main>
<footer class="site-footer">
    <div class="wrap muted">&copy; <?php echo date('Y'); ?> Student Manager</div>
</footer>
</body>
</html>
<?php /**PATH /Users/piyushrauniyar/Desktop/week8/app/views/layouts/master.blade.php ENDPATH**/ ?>