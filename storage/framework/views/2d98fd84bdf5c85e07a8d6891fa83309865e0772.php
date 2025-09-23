<?php echo $__env->make('theme.common.head_common', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>



<body class="landing-page"
    data-pc-preset="<?php echo e(!empty($settings['color_type']) && $settings['color_type'] == 'custom' ? 'custom' : $settings['accent_color']); ?>"
    data-pc-sidebar-theme="light" data-pc-sidebar-caption="<?php echo e($settings['sidebar_caption']); ?>"
    data-pc-direction="<?php echo e($settings['theme_layout']); ?>" data-pc-theme="<?php echo e($settings['theme_mode']); ?>">
<?php /**PATH /home/loreylolim/projects/smart_tenant/smart_tenant/resources/views/theme/common/main_common.blade.php ENDPATH**/ ?>