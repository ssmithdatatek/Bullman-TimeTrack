

<?php $__env->startPush('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link href="<?php echo e(url('assets/css/plugins/dataTables/datatables.min.css')); ?>" rel="stylesheet">
<link href="<?php echo e(url('assets/css/plugins/jasny/jasny-bootstrap.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>Part List</h2>
    </div>
    <div class="col-lg-2">
    </div>
</div>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox ">
                <div class="ibox-title">
                    <h5 id="part-list-message">Part List </h5>
                    <div class="ibox-tools">
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <span class="btn btn-sm btn-success btn-file">
                                <span class="fileinput-new">Import Part #</span>
                                <span class="fileinput-exists">Change</span>
                                <input type="file" name="file" id="file">
                            </span>
                            <span class="fileinput-filename"></span>
                            <a href="#" class="close fileinput-exists" data-dismiss="fileinput" style="float: none">&times;</a>
                        </div>

                        <a href="<?php echo e(route('part.create')); ?>" class="btn btn-custom btn-sm"><i class="fa fa-plus"></i> Add Part</a>
                        <a class="collapse-link">
                            <i class="fa fa-chevron-up"></i>
                        </a>
                        <a class="close-link">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-example" >
                            <thead>
                                <tr>
                                    <th class="d-none"></th>
                                    <th>Part Number</th>
                                    <th>Description</th>
                                    <th>Inactive</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="gradeX">
                                    <td class="d-none"></td>
                                    <td><?php echo e($data->partnumber); ?></td>
                                    <td><?php echo e($data->description); ?></td>
                                    <td><?php echo e($data->inactive); ?></td>
                                    <td>
                                        <a class="btn btn-custom btn-sm" href="<?php echo e(route('part.edit', ['id' => $data->id])); ?>"><i class="fa fa-edit"></i> Edit</a>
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
<script>
    var url_upload = '<?php echo e(route("part.upload")); ?>'
</script>
<script src="<?php echo e(url('assets/js/custom/partlist.js')); ?>"></script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/part/list.blade.php ENDPATH**/ ?>