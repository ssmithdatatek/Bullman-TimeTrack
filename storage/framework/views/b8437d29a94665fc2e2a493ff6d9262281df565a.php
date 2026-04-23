

<?php $__env->startPush('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link href="<?php echo e(url('assets/css/plugins/iCheck/custom.css')); ?>" rel="stylesheet">
<link href="<?php echo e(url('assets/css/plugins/select2/select2.min.css')); ?>" rel="stylesheet">
<link href="<?php echo e(url('assets/css/plugins/select2/select2-bootstrap4.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>Add Machine</h2>
    </div>
    <div class="col-lg-2">
    </div>
</div>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox ">
                <div class="ibox-title">
                    <h5>Add Machine </h5>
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
                            <form role="form" action="<?php echo e(route('machine.create')); ?>" method="post">
                                <?php echo csrf_field(); ?>
                                <div class="form-group row mt-3">
                                    <h2 class="col-6 d-inline">Machine Name </h2>
                                    <div class="col-6">
                                        <input id="machine" type="text" name="machinename" autocomplete="off" placeholder="Enter Machine Name" id="exampleInputEmail2" class="form-control float-right">
                                        <?php if($errors->has('machinename')): ?>
                                            <p class="text-danger"><?php echo e($errors->first('machinename')); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group row mt-3">
                                    <h2 class="col-6 d-inline">Work Cell </h2>
                                    <div class="col-6">
                                        <select class="select2_demo_1 form-control" name="workcell">
                                        <!-- <select data-placeholder="Select Work Cell" id="workcell" class="chosen-select" name="workcell" tabindex="2"> -->
                                            <option value="">-- Select Work Cell --</option>
                                            <option value="workcella">Work Cell A</option>
                                            <option value="workcellb">Work Cell B</option>
                                            <option value="workcellc">Work Cell C</option>
                                        </select>
                                        <?php if($errors->has('workcell')): ?>
                                            <p class="text-danger"><?php echo e($errors->first('workcell')); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group row mt-3">
                                    <h2 class="col-6 d-inline">Inactive </h2>
                                    <div class="col-6">
                                        <input type="checkbox" name="inactive" class="i-checks">
                                    </div>
                                </div>
                                <div class="hr-line-dashed"></div>
                                <div class="form-group row">
                                    <div class="col-sm-4 col-sm-offset-2">
                                        <button class="btn btn-custom btn-sm" type="submit">Create</button>                                    
                                        <a class="btn btn-white btn-sm" href="<?php echo e(route('machine.list')); ?>">Cancel</a>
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
<script src="<?php echo e(url('assets/js/plugins/select2/select2.full.min.js')); ?>"></script>
<script src="<?php echo e(url('assets/js/custom/macr.js')); ?>"></script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/machine/create.blade.php ENDPATH**/ ?>