

<?php $__env->startPush('styles'); ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link href="<?php echo e(url('assets/css/plugins/switchery/switchery.css')); ?>" rel="stylesheet">
    <style>
        .job-error {
            margin-left: 0px;
            margin-top: 10px;
        }
        @media  screen and (max-width:557px){
            .total-time-field{
            display: flex;
            flex-wrap: wrap;
        }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php
    $from = '';
    if (isset($_GET['from']) && $_GET['from'] != null) {
        $from = 'manage';
    }
?>

<?php $__env->startSection('content'); ?>
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Complete a Job</h2>
        </div>
        <div class="col-lg-2">
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox ">
                    <div class="ibox-title">
                        <h5>Complete a Job </h5>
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
                                <form role="form" action="<?php echo e(route('job.complete')); ?>" method="post">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="hidden_complete" id="hidden_complete"
                                        value="<?php echo e($from); ?>" />
                                    <input type="hidden" name="job" value="<?php echo e($job->id); ?>">
                                    <div class="form-group mt-3">
                                        
                                        
                                    </div>
                                    <div class="form-group mt-3">
                                        <h2 class="d-inline">Part Number : </h2>
                                        <h2 class="float-right"><?php echo e($job->part->partnumber); ?></h2>
                                    </div>
                                    <div class="form-group total-time-field mt-3">
                                        <h2 class="d-inline">Total Time for Job : </h2>
                                        <h2 class="float-right"><?php echo e($total_time); ?></h2>
                                    </div>
                                    <!-- <div class="form-group mt-3">
                                            <h2 class="d-inline">Secondary : </h2>
                                            <input type="checkbox" id="secondary" class="js-switch float-right" />
                                        </div> -->
                                    <div class="parts">
                                        <div class="form-group row mt-3">
                                            <h2 class="col-12 col-sm-9 d-inline">How many good parts were made? </h2>
                                            <div class="col-5 col-sm-3">
                                                <input type="number" id="good" name="good" placeholder="0"
                                                    id="exampleInputEmail2" class="form-control float-right">
                                                <?php if($errors->has('good')): ?>
                                                    <p class="text-danger"><?php echo e($errors->first('good')); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row mt-3">
                                            <h2 class="col-12 col-sm-9  d-inline">How many scrap / bad parts? </h2>
                                            <div class="col-5 col-sm-3">
                                                <input type="number" name="bad" placeholder="0" value="0"
                                                    id="exampleInputEmail2" class="form-control float-right">
                                            </div>
                                        </div>
                                        <div class="form-group row mt-3">
                                            <h2 class="col-9  d-inline">Notes: </h2>
                                        </div>
                                        <div class="form-group row mt-3">
                                            <div class="col-12">
                                                <textarea class="form-control float-right" name="notes" id="notes" id="notes" cols="30" rows="3"
                                                    placeholder="Add Note Here...."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-5">
                                        <button class="btn btn-success btn-lg btn-rounded btn-block" type="submit">
                                            <h2> Mark Job Complete</h2>
                                        </button>


                                        <?php if($errors->has('job_error')): ?>
                                            <p class="text-danger job-error"><?php echo e($errors->first('job_error')); ?></p>
                                        <?php endif; ?>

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
    <script src="<?php echo e(url('assets/js/plugins/switchery/switchery.js')); ?>"></script>
    <script>
        $(document).ready(function() {
            $('.chosen-select').chosen({
                width: "100%"
            });

            /*var elem = document.querySelector('.js-switch');
            var switchery = new Switchery(elem, { color: '#1AB394' });

            var $secondary = false;
            $('#secondary').on('change', function (e) {
                $secondary = !$secondary;
                if ($secondary) {
                    $('.parts').addClass('d-none');
                    $('#good').val("0");
                } else {
                    $('.parts').removeClass('d-none');
                    $('#good').val("");
                }
            });*/
        })
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/job/complete.blade.php ENDPATH**/ ?>