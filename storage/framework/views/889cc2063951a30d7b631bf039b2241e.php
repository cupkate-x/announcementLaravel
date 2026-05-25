<?php $__env->startSection('title', 'Archived Announcements – AnnouncePro'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <a href="<?php echo e(route('announcements.index')); ?>" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Announcements
        </a>
        <h1 class="page-title"><i class="fa-solid fa-box-archive"></i> Archived Announcements</h1>
        <p class="page-subtitle"><?php echo e($announcements->total()); ?> deleted announcement<?php echo e($announcements->total() !== 1 ? 's' : ''); ?>. You can restore or permanently delete them here.</p>
    </div>
</div>

<?php if($announcements->isEmpty()): ?>
    <div class="empty-state large">
        <i class="fa-solid fa-box-archive"></i>
        <h3>No archived announcements</h3>
        <p>Nothing has been deleted yet.</p>
        <a href="<?php echo e(route('announcements.index')); ?>" class="btn btn-primary">View Active Posts</a>
    </div>
<?php else: ?>
    <div class="archived-list">
        <?php $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="archived-item">
            <div class="archived-info">
                <span class="badge <?php echo e($item->categoryBadgeClass); ?>"><?php echo e($item->category); ?></span>
                <h3 class="archived-title"><?php echo e($item->title); ?></h3>
                <p class="archived-meta">
                    <i class="fa-solid fa-user-circle"></i> <?php echo e($item->user->name); ?>

                    &nbsp;·&nbsp;
                    <i class="fa-regular fa-calendar-xmark"></i> Deleted <?php echo e($item->deleted_at->diffForHumans()); ?>

                </p>
            </div>

            <div class="archived-actions">
                
                <form method="POST" action="<?php echo e(route('announcements.restore', $item->id)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button type="submit" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-rotate-left"></i> Restore
                    </button>
                </form>

                
                <form method="POST" action="<?php echo e(route('announcements.force-delete', $item->id)); ?>"
                      onsubmit="return confirm('Permanently delete this? This cannot be undone.')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fa-solid fa-trash"></i> Delete Forever
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="pagination-wrap">
        <?php echo e($announcements->links()); ?>

    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel-announcements-fixed\resources\views/announcements/archived.blade.php ENDPATH**/ ?>