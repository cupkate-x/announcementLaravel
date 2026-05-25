

<form method="POST" action="<?php echo e($formAction); ?>" class="announcement-form">
    <?php echo csrf_field(); ?>
    <?php if($formMethod === 'PUT'): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    
    <div class="form-group">
        <label for="title">
            Title <span class="required">*</span>
        </label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?php echo e(old('title', $announcement->title ?? '')); ?>"
            placeholder="Enter a clear, concise title…"
            maxlength="255"
            class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
        />
        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo e($message); ?></span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <span class="field-hint">Min. 5 characters · Max. 255 characters</span>
    </div>

    
    <div class="form-group">
        <label>Category <span class="required">*</span></label>
        <div class="category-options">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="category-radio <?php echo e(strtolower($cat)); ?>">
                    <input
                        type="radio"
                        name="category"
                        value="<?php echo e($cat); ?>"
                        <?php echo e(old('category', $announcement->category ?? '') === $cat ? 'checked' : ''); ?>

                    />
                    <span class="category-radio-box">
                        <?php if($cat === 'Event'): ?> <i class="fa-solid fa-calendar-days"></i>
                        <?php elseif($cat === 'News'): ?> <i class="fa-solid fa-newspaper"></i>
                        <?php else: ?> <i class="fa-solid fa-bell"></i>
                        <?php endif; ?>
                        <?php echo e($cat); ?>

                    </span>
                </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo e($message); ?></span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    
    <div class="form-group">
        <label for="content">
            Content <span class="required">*</span>
        </label>
        <textarea
            id="content"
            name="content"
            rows="8"
            placeholder="Write the full announcement content here…"
            class="form-control <?php echo e($errors->has('content') ? 'is-invalid' : ''); ?>"
        ><?php echo e(old('content', $announcement->content ?? '')); ?></textarea>
        <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo e($message); ?></span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <span class="field-hint">Min. 20 characters</span>
    </div>

    
    <div class="form-group">
        <label for="published_at">
            Publish Date <span class="optional">(optional)</span>
        </label>
        <input
            type="datetime-local"
            id="published_at"
            name="published_at"
            value="<?php echo e(old('published_at', isset($announcement->published_at) ? $announcement->published_at?->format('Y-m-d\TH:i') : '')); ?>"
            class="form-control <?php echo e($errors->has('published_at') ? 'is-invalid' : ''); ?>"
        />
        <?php $__errorArgs = ['published_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo e($message); ?></span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <span class="field-hint">Leave blank to publish immediately</span>
    </div>

    
    <div class="form-group">
        <label class="toggle-label">
            <div class="toggle-switch">
                <input
                    type="checkbox"
                    name="is_highlighted"
                    value="1"
                    id="is_highlighted"
                    <?php echo e(old('is_highlighted', $announcement->is_highlighted ?? false) ? 'checked' : ''); ?>

                />
                <span class="toggle-slider"></span>
            </div>
            <div class="toggle-text">
                <span class="toggle-title">
                    <i class="fa-solid fa-star"></i> Highlight this announcement
                </span>
                <span class="toggle-hint">Highlighted posts appear in the featured banner and dashboard pin.</span>
            </div>
        </label>
    </div>

    
    <div class="form-actions">
        <a href="<?php echo e(route('announcements.index')); ?>" class="btn btn-outline">
            <i class="fa-solid fa-xmark"></i> Cancel
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> <?php echo e($submitLabel); ?>

        </button>
    </div>
</form>
<?php /**PATH C:\xampp\htdocs\laravel-announcements-fixed\resources\views/announcements/_form.blade.php ENDPATH**/ ?>