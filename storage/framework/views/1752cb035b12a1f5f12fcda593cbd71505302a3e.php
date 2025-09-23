<?php $__env->startSection('content'); ?>
    <section class="our-blog pt-0">
        <div class="container">
            <div class="row">

            </div>
        </div>
    </section>

    <?php
        $Section_0 = App\Models\Additional::where('section', 'Section 0')->first();
        $Section_0_content_value = !empty($Section_0->content_value)
            ? json_decode($Section_0->content_value, true)
            : [];
    ?>
    <?php if(empty($Section_0_content_value['section_enabled']) || $Section_0_content_value['section_enabled'] == 'active'): ?>
        <section class="breadcumb-section pt-0">

            <div class="cta-service-v6 cta-banner mx-auto maxw1700 pt120 pt60-sm pb120 pb60-sm bdrs16 position-relative d-flex align-items-center"
                style="background-image: url('<?php echo e(asset(Storage::url($Section_0_content_value['banner_image1_path']))); ?>'); background-position: bottom;">
                
                <div class="container">
                    <div class="row wow fadeInUp">
                        <div class="col-xl-7">
                            <div class="position-relative">
                                <h2 class="text-dark"><?php echo e($Section_0_content_value['title']); ?></h2>
                                <p class="text mb30 text-dark"><?php echo e($Section_0_content_value['sub_title']); ?></p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="our-blog pt40">
        <div class="container">
            <div class=" wow fadeInUp" data-wow-delay="300ms">
                <div class="col-xl-12">
                    <div class="row" id="blog-wrapper">
                        <?php echo $__env->make('theme.blogbox', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script-page'); ?>
    <script>
        $(document).on('click', '.mbp_pagination .page-link', function(e) {
            e.preventDefault();
            let url = $(this).attr('href');

            $.ajax({
                url: url,
                type: 'GET',
                beforeSend: function() {
                    $('#blog-wrapper').html('<div class="text-center py-5">Loading...</div>');
                },
                success: function(data) {
                    $('#blog-wrapper').html(data);
                    window.history.pushState(null, null, url);
                },
                error: function() {
                    alert('Something went wrong.');
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('theme.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/loreylolim/projects/smart_tenant/smart_tenant/resources/views/theme/blog.blade.php ENDPATH**/ ?>