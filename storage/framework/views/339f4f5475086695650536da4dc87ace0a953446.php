

<?php $__env->startPush('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link href="<?php echo e(url('assets/css/plugins/iCheck/custom.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>Edit Part</h2>
    </div>
    <div class="col-lg-2">
    </div>
</div>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox ">
                <div class="ibox-title">
                    <h5>Edit Part </h5>
                    <div class="ibox-tools">
                        <a class="collapse-link">
                            <i class="fa fa-chevron-up"></i>
                        </a>
                        <a class="close-link">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
                <div class="ibox-content">
                    <div class="form-group row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8">
                            <form role="form" action="<?php echo e(route('part.update', ['id' => $data->id])); ?>" method="post">
                                <?php echo method_field('PUT'); ?>
                                <?php echo csrf_field(); ?>
                                <div class="form-group row mt-3">
                                    <h2 class="col-6 d-inline">Part Number </h2>
                                    <div class="col-6">
                                        <input type="number" name="partnumber" value="<?php echo e($data->partnumber); ?>" id="exampleInputEmail2" class="form-control float-right">
                                        <?php if($errors->has('partnumber')): ?>
                                            <p class="text-danger"><?php echo e($errors->first('partnumber')); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group row mt-3">
                                    <h2 class="col-6 d-inline">Description </h2>
                                    <div class="col-6">
                                        <Textarea style="width: 100%; border-color: #e7eaec;" name="description" rows="2">
                                        <?php echo e($data->description); ?>

                                        </Textarea>
                                        <?php if($errors->has('description')): ?>
                                            <p class="text-danger"><?php echo e($errors->first('description')); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group row mt-3">
                                    <h2 class="col-6 d-inline">Inactive </h2>
                                    <div class="col-6">
                                        <input type="checkbox" name="inactive" <?php echo e($data->inactive == 'Yes' ? 'checked' : ''); ?> class="i-checks">
                                    </div>
                                </div>
                                <div class="hr-line-dashed"></div>
                                <div class="form-group row">
                                    <div class="col-sm-4 col-sm-offset-2">
                                        <button class="btn btn-custom btn-sm" type="submit">Save</button>
                                        <a class="btn btn-white btn-sm" href="<?php echo e(route('part.list')); ?>">Cancel</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(url('assets/js/plugins/iCheck/icheck.min.js')); ?>"></script>
<script>
    $(document).ready(function(){
        $('.i-checks').iCheck({
            checkboxClass: 'icheckbox_square-green',
            radioClass: 'iradio_square-green',
        });
    })
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/part/edit.blade.php ENDPATH**/ ?>