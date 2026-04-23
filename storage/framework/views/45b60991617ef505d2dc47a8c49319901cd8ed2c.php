

<?php $__env->startPush('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link href="<?php echo e(url('assets/css/plugins/dataTables/datatables.min.css')); ?>" rel="stylesheet">
<link href="<?php echo e(url('assets/css/plugins/sweetalert/sweetalert.css')); ?>" rel="stylesheet">
<link href="<?php echo e(url('assets/css/plugins/datapicker/datepicker3.css')); ?>" rel="stylesheet">
<link href="<?php echo e(url('assets/css/plugins/select2/select2.min.css')); ?>" rel="stylesheet">
<link href="<?php echo e(url('assets/css/plugins/select2/select2-bootstrap4.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <!-- <h2>All Processing Jobs</h2> -->
        <h2>Jobs</h2>
    </div>
    <div class="col-lg-2">
    </div>
</div>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox ">
                <div class="ibox-title">
                    <!-- <h5>All Processing Jobs</h5>                     -->
                    <h5>Jobs</h5>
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
                    <!-- Filters -->
                    <div class="row">
                        <div class="form-group col-lg-2 col-md-3 col-sm-4 col-xs-3" id="data_1">
                            <label class="font-normal">From Date</label>
                            <div class="input-group date">
                                <input id="job_from_date" autocomplete="off" type="text" class="form-control" value="<?php echo e(date('m/d/Y',strtotime($start_date))); ?>"><span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="form-group col-lg-2 col-md-3 col-sm-4 col-xs-3" id="data_1">
                            <label class="font-normal">To Date</label>
                            <div class="input-group date">
                                <input id="job_to_date" autocomplete="off" type="text" class="form-control" value="<?php echo e(date('m/d/Y',strtotime($end_date))); ?>"><span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="form-group col-lg-2 col-md-3 col-sm-4 col-xs-3">
                            <label class="font-normal">Type</label>
                            <select id="option_type" data-placeholder="Select Type..." class="select2_demo_1 form-control"  tabindex="2">
                                <option value="">-- Select Type --</option>
                                <option value="active" <?php if(isset($type_val) && $type_val != ''): ?> selected <?php endif; ?>>Active</option>
                                <option value="all">All</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-example">
                            <thead>
                                <tr>
                                    <th>User Name</th>
                                    <th>Job Info</th>
                                    <th>Job Created</th>
                                    <th>Job Completed</th>
                                    <th>Total Time</th>
                                    <th>Notes</th>
                                    <th class="notexport">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="gradeX">
                                    <td><?php echo e($job['username']); ?></td>
                                    <td>
                                        <?php echo e($job['jobinfo']); ?>

                                    </td>
                                    <td>
                                        <?php echo e($job['started_date']); ?>

                                    </td>
                                    <td>
                                        <?php echo e($job['completed_date']); ?>

                                    </td>
                                    <td>
                                        <?php echo e($job['time_to_complete']); ?>

                                    </td>
                                    <td>
                                        <?php echo e($job['notes']); ?>

                                    </td>
                                    <td>
                                        <!-- <?php if($job['active'] == 'Yes'): ?> -->
                                        <!-- <button class="btn btn-warning btn-sm pause" data-value="<?php echo e($job['id']); ?>"><i class="fa fa-pause"></i> Pause</button>-->
                                        <!-- <?php endif; ?> -->
                                        <button class="btn btn-warning btn-sm edit mt-1" data-value="<?php echo e($job['id']); ?>"><i class="fa fa-edit"></i> Edit</button>
                                        <button class="btn btn-danger btn-sm delete mt-1" data-value="<?php echo e($job['id']); ?>"><i class="fa fa-trash"></i> Delete</button>
                                        <?php if($job['active'] == 'Yes'): ?>
                                        <button class="btn btn-success btn-sm complete mt-1" data-value="<?php echo e($job['id']); ?>"><i class="fa fa-check-square-o"></i> Complete</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script src="<?php echo e(url('assets/js/plugins/dataTables/datatables.min.js')); ?>"></script>
<script src="<?php echo e(url('assets/js/plugins/dataTables/dataTables.bootstrap4.min.js')); ?>"></script>
<script src="<?php echo e(url('assets/js/plugins/sweetalert/sweetalert.min.js')); ?>"></script>
<script src="<?php echo e(url('assets/js/plugins/datapicker/bootstrap-datepicker.js')); ?>"></script>
<script src="<?php echo e(url('assets/js/plugins/select2/select2.full.min.js')); ?>"></script>
<script>
    var url_del = '<?php echo e(route("user.delete")); ?>';
</script>
<!-- <script src="<?php echo e(url('assets/js/custom/ulist.js')); ?>"></script> -->
<script>
    var url_update = '<?php echo e(route("job.update")); ?>';
    var url_complete = "<?php echo e(route('job.complete')); ?>";
    var url_delete = "<?php echo e(route('job.deleteJob')); ?>";
    var url_check_related_records = "<?php echo e(route('job.checkrecord')); ?>";
    var url_filter = "<?php echo e(route('job.filter')); ?>";
    var url_edit = "<?php echo e(route('job.edit')); ?>";
</script>
<script src="<?php echo e(url('assets/js/custom/pc.js')); ?>"></script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/job/process.blade.php ENDPATH**/ ?>