

<?php $__env->startPush('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link href="<?php echo e(url('assets/css/plugins/dataTables/datatables.min.css')); ?>" rel="stylesheet">
<link href="<?php echo e(url('assets/css/plugins/datapicker/datepicker3.css')); ?>" rel="stylesheet">
<style>
    .job-detail{
        background-color: rgba(0,0,0,.05);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>Part Number Production Report</h2>
    </div>
    <div class="col-lg-2">
    </div>
</div>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox ">
                <div class="ibox-title">
                    <h5>Part Number Production Report</h5>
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
                    <div class="row">
                        <div class="form-group col-lg-2 col-md-3 col-sm-4 col-xs-3" id="data_1">
                            <label class="font-normal">From Date</label>
                            <div class="input-group date">
                                <input id="from_date" autocomplete="off" type="text" class="form-control" value=""><span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="form-group col-lg-2 col-md-3 col-sm-4 col-xs-3" id="data_1">
                            <label class="font-normal">To Date</label>
                            <div class="input-group date">
                                <input id="to_date" autocomplete="off" type="text" class="form-control" value=""><span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="form-group col-lg-2 col-md-3 col-sm-4 col-xs-3">
                            <label class="font-normal">Part Number</label>
                            <select id="part_number" data-placeholder="Select Part Number..." class="chosen-select"  tabindex="2">
                                <option value="">-- Select Part Number --</option>
                                <?php $__currentLoopData = $parts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($part->id); ?>"><?php echo e($part->partnumber); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <!-- <table class="table table-striped table-bordered table-hover dataTables-example" > -->
                        <table class="table table-bordered table-hover dataTables-example" >
                            <thead>
                                <tr>
                                    <!-- <th class="d-none">No</th> -->
                                    <th>Part Number</th>
                                    <th>Date</th>
                                    <th>Employee</th>
                                    
                                    <th>Qty Good</th>
                                    <th>Qty Bad</th>
                                    <th>Time to Complete</th>
                                    <th>Standard Hrs</th>
                                </tr>
                            </thead>
                            <tbody id="result">
                                <?php $__currentLoopData = $datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="gradeX">
                                    <!-- <td class="d-none"></td> -->
                                    <td><?php echo e($job['part']); ?></td>
                                    <td><?php echo e($job['updated_at']); ?></td>
                                    <td><?php echo e($job['user']); ?></td>
                                    <td><?php echo e($job['qty_good']); ?></td>
                                    <td><?php echo e($job['qty_bad']); ?></td>
                                    <td><?php echo e($job['time_to_complete']); ?></td>
                                    <td><?php echo e($job['part_hr']); ?></td>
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
<script src="<?php echo e(url('assets/js/plugins/datapicker/bootstrap-datepicker.js')); ?>"></script>
<script>
    var url_part = '<?php echo e(route("report.partnumber")); ?>';
</script>
<script src="<?php echo e(url('assets/js/custom/part.js')); ?>"></script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/report/partnumber.blade.php ENDPATH**/ ?>