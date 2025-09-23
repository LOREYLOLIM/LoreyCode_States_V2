<div class="row">
    <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-sm-6 col-xl-3">
            <div class="blog-style1">
                <div class="blog-img" >
                    <a href="<?php echo e(route('blog.detail', ['code' => $user->code, 'slug' => $blog->slug])); ?>">
                        <img class="location-img" src="<?php echo e(Storage::url('upload/blog/image/' . $blog->image)); ?>" alt="<?php echo e($blog->title); ?>">
                    </a>
                </div>
                <div class="blog-content">
                    <a class="date" href=""><?php echo e(dateformat($blog->created_at)); ?></a>
                    <h4 class="title mt-1">
                        <a href="<?php echo e(route('blog.detail', ['code' => $user->code, 'slug' => $blog->slug])); ?>"><?php echo e($blog->title); ?></a>
                    </h4>
                    <p class="text mb-0"><?php echo e(\Illuminate\Support\Str::limit(strip_tags($blog->content), 50, '...')); ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row">
    <div class="mbp_pagination text-center">
        <?php if($blogs->hasPages()): ?>
            <ul class="page_navigation">
                <?php if($blogs->onFirstPage()): ?>
                    <li class="page-item disabled"><span class="page-link"><span class="fas fa-angle-left"></span></span></li>
                <?php else: ?>
                    <li class="page-item"><a class="page-link" href="<?php echo e($blogs->previousPageUrl()); ?>"><span class="fas fa-angle-left"></span></a></li>
                <?php endif; ?>

                <?php $__currentLoopData = $blogs->links()->elements[0]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(is_string($page)): ?>
                        <li class="page-item disabled"><span class="page-link"><?php echo e($page); ?></span></li>
                    <?php else: ?>
                        <li class="page-item <?php echo e($page == $blogs->currentPage() ? 'active' : ''); ?>">
                            <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($blogs->hasMorePages()): ?>
                    <li class="page-item"><a class="page-link" href="<?php echo e($blogs->nextPageUrl()); ?>"><span class="fas fa-angle-right"></span></a></li>
                <?php else: ?>
                    <li class="page-item disabled"><span class="page-link"><span class="fas fa-angle-right"></span></span></li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>

        <p class="mt10 mb-0 pagination_page_count text-center">
            <?php echo e(($blogs->currentPage() - 1) * $blogs->perPage() + 1); ?> –
            <?php echo e(min($blogs->currentPage() * $blogs->perPage(), $blogs->total())); ?>

            of <?php echo e($blogs->total()); ?> blog<?php echo e($blogs->total() > 1 ? 's' : ''); ?> available
        </p>
    </div>
</div>
<?php /**PATH /home/loreylolim/projects/smart_tenant/smart_tenant/resources/views/theme/blogbox.blade.php ENDPATH**/ ?>