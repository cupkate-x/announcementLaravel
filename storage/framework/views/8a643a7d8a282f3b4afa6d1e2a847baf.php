<?php $__env->startSection('title', 'Announcements – AnnouncePro'); ?>

<?php $__env->startSection('content'); ?>


<?php if($latestHighlight && !$search && !$category): ?>
<div class="highlight-banner">
    <div class="highlight-banner-inner">
        <span class="highlight-banner-tag"><i class="fa-solid fa-star"></i> Featured</span>
        <div class="highlight-banner-body">
            <span class="badge <?php echo e($latestHighlight->categoryBadgeClass); ?>"><?php echo e($latestHighlight->category); ?></span>
            <a href="<?php echo e(route('announcements.show', $latestHighlight)); ?>" class="highlight-banner-title">
                <?php echo e($latestHighlight->title); ?>

            </a>
            <p><?php echo e($latestHighlight->excerpt); ?></p>
        </div>
        <a href="<?php echo e(route('announcements.show', $latestHighlight)); ?>" class="btn btn-sm btn-white">
            Read <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</div>
<?php endif; ?>


<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-newspaper"></i> Announcements</h1>
        <p class="page-subtitle">
            <?php echo e($announcements->total()); ?> announcement<?php echo e($announcements->total() !== 1 ? 's' : ''); ?>

            <?php if($search): ?> for "<strong><?php echo e($search); ?></strong>" <?php endif; ?>
            <?php if($category): ?> in <strong><?php echo e($category); ?></strong> <?php endif; ?>
        </p>
    </div>
    <?php if(auth()->user()->role === 'admin'): ?>
    <a href="<?php echo e(route('announcements.create')); ?>" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> New Announcement
    </a>
    
    <?php endif; ?>
</div>


<form method="GET" action="<?php echo e(route('announcements.index')); ?>" class="search-bar">
    <div class="search-input-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input
            type="text"
            name="search"
            placeholder="Search by title or content…"
            value="<?php echo e($search); ?>"
            class="search-input"
        />
    </div>

    <div class="filter-group">
        <?php $__currentLoopData = \App\Models\Announcement::$categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('announcements.index', array_merge(request()->only('search'), ['category' => $cat]))); ?>"
               class="filter-chip <?php echo e($category === $cat ? 'active' : ''); ?> chip-<?php echo e(strtolower($cat)); ?>">
                <?php if($cat === 'Event'): ?> <i class="fa-solid fa-calendar-days"></i>
                <?php elseif($cat === 'News'): ?> <i class="fa-solid fa-newspaper"></i>
                <?php else: ?> <i class="fa-solid fa-bell"></i>
                <?php endif; ?>
                <?php echo e($cat); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="search-actions">
        <button type="submit" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-magnifying-glass"></i> Search
        </button>
        <?php if($search || $category): ?>
        <?php if(auth()->user()->role === 'admin'): ?>
            <a href="<?php echo e(route('announcements.index')); ?>" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-xmark"></i> Clear
            </a>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</form>


<?php if($announcements->isEmpty()): ?>
    <div class="empty-state large">
        <i class="fa-regular fa-folder-open"></i>
        <h3>No announcements found</h3>
        
        <?php if(auth()->user()->role === 'admin'): ?>
        <a href="<?php echo e(route('announcements.create')); ?>" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Create One
        </a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="announcements-grid">
        <?php $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="announcement-card <?php echo e($announcement->is_highlighted ? 'is-highlighted' : ''); ?>">
            <?php if($announcement->is_highlighted): ?>
                <div class="card-highlight-ribbon"><i class="fa-solid fa-star"></i></div>
            <?php endif; ?>

            <div class="card-header">
                <span class="badge <?php echo e($announcement->categoryBadgeClass); ?>">
                    <?php if($announcement->category === 'Event'): ?> <i class="fa-solid fa-calendar-days"></i>
                    <?php elseif($announcement->category === 'News'): ?> <i class="fa-solid fa-newspaper"></i>
                    <?php else: ?> <i class="fa-solid fa-bell"></i>
                    <?php endif; ?>
                    <?php echo e($announcement->category); ?>

                </span>
                <span class="card-date"><?php echo e($announcement->created_at->format('M d, Y')); ?></span>
            </div>

            <h3 class="card-title">
                <a href="<?php echo e(route('announcements.show', $announcement)); ?>"><?php echo e($announcement->title); ?></a>
            </h3>

            <p class="card-excerpt"><?php echo e($announcement->excerpt); ?></p>

            <div class="card-footer">
                <span class="card-author">
                    <i class="fa-solid fa-user-circle"></i>
                    <?php echo e($announcement->user->name); ?>

                </span>
                <div class="card-actions">

    
    <a href="<?php echo e(route('announcements.show', $announcement)); ?>"
       class="btn-icon">
        <i class="fa-solid fa-eye"></i>
    </a>

    
    <?php if(auth()->user()->role === 'admin'): ?>

    <a href="<?php echo e(route('announcements.edit', $announcement)); ?>"
       class="btn-icon">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>

    <form method="POST"
          action="<?php echo e(route('announcements.destroy', $announcement)); ?>"
          style="display:inline">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>

        <button type="submit"
                class="btn-icon"
                onclick="return confirm('Delete this announcement?')">
            <i class="fa-solid fa-trash"></i>
        </button>
    </form>

    <?php endif; ?>

</div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="pagination-wrap">
        <?php echo e($announcements->links()); ?>

    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel-announcements-fixed\resources\views/announcements/index.blade.php ENDPATH**/ ?>