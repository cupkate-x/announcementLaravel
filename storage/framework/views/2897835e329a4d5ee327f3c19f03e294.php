<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $__env->yieldContent('title', 'Announcement System'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>" />
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>


<nav class="navbar">
    <div class="nav-container">
        <a href="<?php echo e(route('dashboard')); ?>" class="nav-brand">
            <i class="fa-solid fa-bullhorn"></i>
            <span>CPC Announcements</span>
        </a>

        <div class="nav-links">
            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            <a href="<?php echo e(route('announcements.index')); ?>" class="<?php echo e(request()->routeIs('announcements.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-newspaper"></i> Announcements
            </a>
        </div>

        <div class="nav-user">
            <span class="user-name">
                <i class="fa-solid fa-circle-user"></i>
                <?php echo e(Auth::user()->name); ?>

            </span>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>


<div class="flash-wrapper">
    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <?php echo e(session('success')); ?>

            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-xmark"></i>
            <?php echo e(session('error')); ?>

            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    <?php endif; ?>
</div>


<main class="main-content">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="footer">
    <p>&copy; <?php echo e(date('Y')); ?> AnnouncePro &mdash; Laravel Announcement System</p>
</footer>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel-announcements-fixed\resources\views/layouts/app.blade.php ENDPATH**/ ?>