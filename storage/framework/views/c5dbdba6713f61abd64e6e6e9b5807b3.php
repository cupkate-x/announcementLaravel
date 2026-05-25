<?php $__env->startSection('title', 'Dashboard – CPC Announcements'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-gauge"></i> Dashboard</h1>
        <p class="page-subtitle">Welcome back, <?php echo e(Auth::user()->name); ?>! Here's today's overview.</p>
    </div>
   <?php if(auth()->user()->role === 'admin'): ?>
<a href="<?php echo e(route('announcements.create')); ?>" class="btn btn-primary">
     New Announcement
</a>

<?php endif; ?>
</div>


<div class="stats-grid">
    <div class="stat-card stat-total">
        <div class="stat-icon"><i class="fa-solid fa-layer-group"></i></div>
        <div class="stat-info">
            <span class="stat-number"><?php echo e($stats['total']); ?></span>
            <span class="stat-label">Total Posts</span>
        </div>
    </div>
    <div class="stat-card stat-event">
        <div class="stat-icon"><i class="fa-solid fa-calendar-days"></i></div>
        <div class="stat-info">
            <span class="stat-number"><?php echo e($stats['events']); ?></span>
            <span class="stat-label">Events</span>
        </div>
    </div>
    <div class="stat-card stat-news">
        <div class="stat-icon"><i class="fa-solid fa-newspaper"></i></div>
        <div class="stat-info">
            <span class="stat-number"><?php echo e($stats['news']); ?></span>
            <span class="stat-label">News</span>
        </div>
    </div>
    <div class="stat-card stat-reminder">
        <div class="stat-icon"><i class="fa-solid fa-bell"></i></div>
        <div class="stat-info">
            <span class="stat-number"><?php echo e($stats['reminders']); ?></span>
            <span class="stat-label">Reminders</span>
        </div>
    </div>
    <div class="stat-card stat-highlight">
        <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
        <div class="stat-info">
            <span class="stat-number"><?php echo e($stats['highlighted']); ?></span>
            <span class="stat-label">Highlighted</span>
        </div>
    </div>
   <?php if(auth()->user()->role === 'admin'): ?>
<div class="stat-card stat-mine">
    <div class="stat-icon"><i class="fa-solid fa-user-pen"></i></div>
    <div class="stat-info">
        <span class="stat-number"><?php echo e($stats['my_posts']); ?></span>
        <span class="stat-label">My Posts</span>
    </div>
</div>
<?php endif; ?>
</div>

<div class="dashboard-grid">
    
    <?php if($highlighted): ?>
    <div class="dashboard-section highlight-section">
        <h2 class="section-title">
            <i class="fa-solid fa-star"></i> Pinned Announcement
        </h2>
        <div class="highlight-card">
            <div class="highlight-badge">
                <i class="fa-solid fa-thumbtack"></i> Highlighted
            </div>
            <span class="badge <?php echo e($highlighted->categoryBadgeClass); ?>"><?php echo e($highlighted->category); ?></span>
            <h3><?php echo e($highlighted->title); ?></h3>
            <p><?php echo e($highlighted->excerpt); ?></p>
            <div class="highlight-meta">
                <span><i class="fa-solid fa-user"></i> <?php echo e($highlighted->user->name); ?></span>
                <span><i class="fa-regular fa-clock"></i> <?php echo e($highlighted->created_at->diffForHumans()); ?></span>
            </div>
            <a href="<?php echo e(route('announcements.show', $highlighted)); ?>" class="btn btn-sm btn-outline">
                Read More <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="dashboard-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fa-solid fa-clock-rotate-left"></i> Recent Activity
            </h2>
            <a href="<?php echo e(route('announcements.index')); ?>" class="btn btn-sm btn-outline">View All</a>
        </div>

        <?php if($recentAnnouncements->isEmpty()): ?>
            <div class="empty-state">
                <i class="fa-regular fa-folder-open"></i>
                <p>No announcements yet.</p>
            </div>
        <?php else: ?>
            <div class="activity-list">
                <?php $__currentLoopData = $recentAnnouncements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="activity-item">
                    <div class="activity-icon category-<?php echo e(strtolower($item->category)); ?>">
                        <?php if($item->category === 'Event'): ?> <i class="fa-solid fa-calendar-days"></i>
                        <?php elseif($item->category === 'News'): ?> <i class="fa-solid fa-newspaper"></i>
                        <?php else: ?> <i class="fa-solid fa-bell"></i>
                        <?php endif; ?>
                    </div>
                    <div class="activity-content">
                        <a href="<?php echo e(route('announcements.show', $item)); ?>" class="activity-title">
                            <?php echo e(Str::limit($item->title, 55)); ?>

                        </a>
                        <span class="activity-meta">
                            <span class="badge <?php echo e($item->categoryBadgeClass); ?>"><?php echo e($item->category); ?></span>
                            <?php echo e($item->created_at->diffForHumans()); ?>

                        </span>
                    </div>
                    <?php if($item->is_highlighted): ?>
                        <i class="fa-solid fa-star text-highlight" title="Highlighted"></i>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</div>


<div class="quick-actions">
    <h2 class="section-title"><i class="fa-solid fa-bolt"></i> Quick Actions</h2>
    <div class="actions-row">
       <a href="<?php echo e(route('announcements.index')); ?>" class="action-card">
    <i class="fa-solid fa-clipboard-list"></i>
    <span>New Announcement</span>
</a>
        <a href="<?php echo e(route('announcements.index', ['category' => 'Event'])); ?>" class="action-card">
            <i class="fa-solid fa-calendar-days"></i>
            <span>Browse Events</span>
        </a>
        <a href="<?php echo e(route('announcements.index', ['category' => 'News'])); ?>" class="action-card">
            <i class="fa-solid fa-newspaper"></i>
            <span>Browse News</span>
        </a>
        <a href="<?php echo e(route('announcements.index', ['category' => 'Reminder'])); ?>" class="action-card">
            <i class="fa-solid fa-bell"></i>
            <span>Browse Reminders</span>
        </a>
      <?php if(auth()->user()->role === 'admin'): ?>
<a href="<?php echo e(route('announcements.archived')); ?>" class="action-card">
    <i class="fa-solid fa-box-archive"></i>
    <span>Archived Posts</span>
</a>
<?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel-announcements-fixed\resources\views/dashboard/index.blade.php ENDPATH**/ ?>