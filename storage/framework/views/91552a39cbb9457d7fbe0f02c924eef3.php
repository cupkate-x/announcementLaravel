<?php $__env->startSection('title', $announcement->title . ' – AnnouncePro'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <a href="<?php echo e(route('announcements.index')); ?>" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Announcements
        </a>
        <h1 class="page-title"><?php echo e($announcement->title); ?></h1>
    </div>
    <div class="header-actions">
        <?php if(auth()->user()->role === 'admin'): ?>

<a href="<?php echo e(route('announcements.edit', $announcement)); ?>"
   class="btn btn-outline">
    <i class="fa-solid fa-pen-to-square"></i> Edit
</a>

<form method="POST"
      action="<?php echo e(route('announcements.destroy', $announcement)); ?>"
      style="display:inline">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>

    <button type="submit"
            class="btn btn-danger">
        <i class="fa-solid fa-trash"></i> Delete
    </button>
</form>

<?php endif; ?>
    </div>
</div>

<div class="show-layout">
    
    <article class="show-card">
        <?php if($announcement->is_highlighted): ?>
            <div class="show-highlight-banner">
                <i class="fa-solid fa-star"></i> This is a highlighted announcement
            </div>
        <?php endif; ?>

        <div class="show-meta">
            <span class="badge <?php echo e($announcement->categoryBadgeClass); ?>">
                <?php if($announcement->category === 'Event'): ?> <i class="fa-solid fa-calendar-days"></i>
                <?php elseif($announcement->category === 'News'): ?> <i class="fa-solid fa-newspaper"></i>
                <?php else: ?> <i class="fa-solid fa-bell"></i>
                <?php endif; ?>
                <?php echo e($announcement->category); ?>

            </span>

            <span class="meta-item">
                <i class="fa-solid fa-user-circle"></i>
                Posted by <strong><?php echo e($announcement->user->name); ?></strong>
            </span>
            <span class="meta-item">
                <i class="fa-regular fa-calendar"></i>
                <?php echo e($announcement->created_at->format('F d, Y \a\t g:i A')); ?>

            </span>
            <?php if($announcement->updated_at->ne($announcement->created_at)): ?>
                <span class="meta-item meta-muted">
                    <i class="fa-regular fa-pen-to-square"></i>
                    Updated <?php echo e($announcement->updated_at->diffForHumans()); ?>

                </span>
            <?php endif; ?>
        </div>

        <div class="show-content">
            <?php echo nl2br(e($announcement->content)); ?>

        </div>
    </article>

    
    <aside class="show-sidebar">
        <div class="sidebar-card">
            <h3><i class="fa-solid fa-circle-info"></i> Details</h3>
            <ul class="detail-list">
                <li>
                    <span>Category</span>
                    <span class="badge <?php echo e($announcement->categoryBadgeClass); ?>"><?php echo e($announcement->category); ?></span>
                </li>
                <li>
                    <span>Author</span>
                    <strong><?php echo e($announcement->user->name); ?></strong>
                </li>
                <li>
                    <span>Published</span>
                    <strong><?php echo e($announcement->published_at ? $announcement->published_at->format('M d, Y') : 'Immediately'); ?></strong>
                </li>
                <li>
                    <span>Highlighted</span>
                    <?php if($announcement->is_highlighted): ?>
                        <span class="text-highlight"><i class="fa-solid fa-star"></i> Yes</span>
                    <?php else: ?>
                        <span class="text-muted">No</span>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
<?php if(auth()->user()->role === 'admin'): ?>
        <div class="sidebar-card">
            
            <h3><i class="fa-solid fa-bolt"></i> Actions</h3>
            <div class="sidebar-actions">
                <a href="<?php echo e(route('announcements.edit', $announcement)); ?>" class="btn btn-primary btn-full">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Announcement
                </a>
                <a href="<?php echo e(route('announcements.create')); ?>" class="btn btn-outline btn-full">
                    <i class="fa-solid fa-plus"></i> New Announcement
                </a>
                <form method="POST" action="<?php echo e(route('announcements.destroy', $announcement)); ?>"
                      onsubmit="return confirm('Delete this announcement?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger btn-full">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </aside>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel-announcements-fixed\resources\views/announcements/show.blade.php ENDPATH**/ ?>