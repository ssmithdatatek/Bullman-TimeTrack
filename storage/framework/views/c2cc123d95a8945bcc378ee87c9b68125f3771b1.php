
<?php $__env->startPush('styles'); ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link href="<?php echo e(url('assets/css/plugins/dataTables/datatables.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(url('assets/css/plugins/datapicker/datepicker3.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(url('assets/css/plugins/dataTables/datatables.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(url('assets/css/plugins/jasny/jasny-bootstrap.min.css')); ?>" rel="stylesheet">
    <style>
        .color {
            background-color: rgba(0, 0, 0, .05);
        }

        .upload-btn-right {
            padding-top: 27px;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Upload Timesheet Report</h2>
        </div>
        <div class="col-lg-2">
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox ">
                    <div class="ibox-title">
                        <h5>Upload Timesheet Report</h5>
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

                            <div class="alert alert-success d-none" id="success">

                            </div>



                            <div class="alert alert-danger d-none" id="danger">

                            </div>


                        <div class="row">
                            <div class="form-group col-xl-3 col-lg-6 col-md-6" id="data_1">
                                <label class="font-normal">From Date</label>
                                <div class="input-group date">
                                    <input id="from_date" autocomplete="off" type="text" class="form-control"
                                        value=""><span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>
                            <div class="form-group col-xl-3 col-lg-6 col-md-6" id="data_1">
                                <label class="font-normal">To Date</label>
                                <div class="input-group date">
                                    <input id="to_date" autocomplete="off" type="text" class="form-control"
                                        value=""><span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>
                            <div class="form-group col-xl-3 col-lg-6 col-md-6">
                                <div class="fileinput fileinput-new w-100" data-provides="fileinput">
                                    <label class="font-normal">Upload File</label>
                                    <div class="input-group file">
                                        <input type="file" name="file" id="file">
                                    </div>
                                    <span class="fileinput-filename"></span>
                                </div>
                            </div>

                            <div class="form-group col-xl-3 col-lg-6 col-md-6 upload-btn-right">
                                <button class="btn btn-primary" id="upload">Upload</button>
                            </div>

                            <div class="form-group col-xl-3 col-lg-6 col-md-6">
                                <button class="btn btn-primary" id="search">Search</button>
                            </div>
                        </div>
                        <div class="row">
                            <div id="validationMessage" class="text-danger col-12"></div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover dataTables-example">
                                <thead>
                                    <tr>
                                        <th>From Date</th>
                                        <th>To Date</th>
                                        <th>Employee Number</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Pay Type Name</th>
                                        <th>Regular Hours</th>
                                        <th>OT1 Hours</th>
                                        <th>Paid Hours</th>
                                        <th>Unpaid Hours</th>
                                    </tr>
                                </thead>
                                <tbody id="result">
                                    <?php $__currentLoopData = $employeeData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="gradeX">
                                            <td><?php echo e($data['from_date']); ?></td>
                                            <td><?php echo e($data['to_date']); ?></td>
                                            <td><?php echo e($data['emp_number']); ?></td>
                                            <td><?php echo e($data['first_name']); ?></td>
                                            <td><?php echo e($data['last_name']); ?></td>
                                            <td><?php echo e($data['pay_type_name']); ?></td>
                                            <td><?php echo e($data['regular_hours']); ?></td>
                                            <td><?php echo e($data['ot1_hours']); ?></td>
                                            <td><?php echo e($data['paid_hours']); ?></td>
                                            <td><?php echo e($data['unpaid_hours']); ?></td>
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
        var url_uploadTimesheet = '<?php echo e(route('upload.uploadTimesheet')); ?>';
        var url_SearchTimesheetData = '<?php echo e(route('upload.SearchTimesheetData')); ?>';
    </script>
    <script src="<?php echo e(url('assets/js/custom/StandardTi.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/upload/timesheet.blade.php ENDPATH**/ ?>