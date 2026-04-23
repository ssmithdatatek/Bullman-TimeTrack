

<?php $__env->startPush('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link href="<?php echo e(url('assets/css/plugins/select2/select2.min.css')); ?>" rel="stylesheet">
<link href="<?php echo e(url('assets/css/plugins/select2/select2-bootstrap4.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>User Edit</h2>
    </div>
    <div class="col-lg-2">
    </div>
</div>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox ">
                <div class="ibox-title">
                    <h5>User Edit </h5>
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
                            <form role="form" action="<?php echo e(route('user.update', ['id' => $user->id])); ?>" method="post">
                                <?php echo method_field('PUT'); ?>
                                <?php echo csrf_field(); ?>
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="name" placeholder="Enter fullname" class="form-control" value="<?php echo e($user->name); ?>">
                                    <?php if($errors->has('name')): ?>
                                        <p class="text-danger"><?php echo e($errors->first('name')); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <label>User Name</label>
                                    <input type="text" name="username" placeholder="Enter Username" class="form-control" value="<?php echo e($user->username); ?>">
                                    <?php if($errors->has('username')): ?>
                                        <p class="text-danger"><?php echo e($errors->first('username')); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <label>Role</label>
                                    <select class="select2_demo_1 form-control" id="select" name="role">
                                        <option value="Admin" <?php echo e($user->role == 'Admin' ? 'selected' : ''); ?>>Admin</option>
                                        <option value="Employee" <?php echo e($user->role == 'Employee' ? 'selected' : ''); ?>>Employee</option>
                                    </select>
                                    <?php if($errors->has('role')): ?>
                                        <p class="text-danger"><?php echo e($errors->first('role')); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" placeholder="Enter password" class="form-control">
                                    <?php if($errors->has('password')): ?>
                                        <p class="text-danger"><?php echo e($errors->first('password')); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <input type="password" name="password_confirmation" placeholder="Enter confirm_password" class="form-control">
                                    <?php if($errors->has('password_confirmation')): ?>
                                        <p class="text-danger"><?php echo e($errors->first('password_confirmation')); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <label>Employee Number</label>
                                    <input type="text" name="emp_number" placeholder="Enter Employee Number" class="form-control" value="<?php echo e($user->emp_number); ?>">
                                    <?php if($errors->has('emp_number')): ?>
                                        <p class="text-danger"><?php echo e($errors->first('emp_number')); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group row mt-3">
                                    <div class="col-lg-12">
                                        <a class="btn btn-sm btn-default float-right m-t-n-xs" href="<?php echo e(route('user.list')); ?>"><strong>Cancel</strong></a>
                                        <button class="btn btn-sm btn-custom float-right m-t-n-xs mr-3" type="submit"><strong>Save</strong></button>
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
<script src="<?php echo e(url('assets/js/plugins/select2/select2.full.min.js')); ?>"></script>
<script>
    $(document).ready(function(){
        $('.chosen-select').chosen({width: "100%"});

        $(".select2_demo_1").select2({
            theme: 'bootstrap4',
        });
    })
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/user/edit.blade.php ENDPATH**/ ?>