<?php echo e(Form::open(['url' => 'contact', 'method' => 'post'])); ?>

<div class="modal-body">
    <div class="row">
        <div class="form-group  col-md-12">
            <?php echo e(Form::label('name', __('Name'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter contact name')])); ?>

        </div>
        <div class="form-group  col-md-12">
            <?php echo e(Form::label('email', __('Email'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('email', null, ['class' => 'form-control', 'placeholder' => __('Enter contact email')])); ?>

        </div>
        <div class="form-group  col-md-12">
            <?php echo e(Form::label('contact_number', __('Contact Number'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::number('contact_number', null, ['class' => 'form-control', 'placeholder' => __('Enter contact number')])); ?>

            <small class="form-text text-muted">
                <?php echo e(__('Please enter the number with country code. e.g., +91XXXXXXXXXX')); ?>

            </small>
        </div>

        <div class="form-group  col-md-12">
            <?php echo e(Form::label('subject', __('Subject'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('subject', null, ['class' => 'form-control', 'placeholder' => __('Enter contact subject')])); ?>

        </div>
        <div class="form-group  col-md-12">
            <?php echo e(Form::label('message', __('Message'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::textarea('message', null, ['class' => 'form-control', 'rows' => 5])); ?>

        </div>
    </div>
</div>
<div class="modal-footer">

    <?php echo e(Form::submit(__('Create'), ['class' => 'btn btn-secondary btn-rounded'])); ?>

</div>
<?php echo e(Form::close()); ?>

<?php /**PATH /home/loreylolim/projects/smart_tenant/smart_tenant/resources/views/contact/create.blade.php ENDPATH**/ ?>