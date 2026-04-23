

<?php $__env->startPush('styles'); ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link href="<?php echo e(url('assets/css/plugins/select2/select2.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(url('assets/css/plugins/select2/select2-bootstrap4.min.css')); ?>" rel="stylesheet">
    <style>
        .part-search {
            top: 196.6px;
            left: 15px;
            display: block;
        }

        .part-search-item:focus,
        .part-search-item:hover {
            color: #fff;
            text-decoration: none;
            background-color: #1ab394;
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
            <h2>Start a Job</h2>
        </div>
        <div class="col-lg-2">
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox ">
                    <div class="ibox-title">
                        <h5>Start a Job </h5>
                        <div class="ibox-tools">
                            <a class="collapse-link">
                                <i class="fa fa-chevron-up"></i>
                            </a>
                            <a class="close-link">
                                <i class="fa fa-times"></i>
                            </a>
                        </div>
                    </div>
                    <?php if(Session::has('message')): ?>
                        <div class="alert alert-info">
                            <?php echo e(Session::get('message')); ?>

                        </div>
                    <?php endif; ?>

                    <div class="ibox-content">
                        <div class="form-group row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                                <form role="form" action="<?php echo e(route('job.create')); ?>" method="post">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="hidden_from" id="hidden_from" value="<?php echo e($from); ?>" />
                                    
                                    <div class="form-group mt-5">
                                        <label>
                                            <h4> What part are you making?</h4>
                                        </label>
                                        <!--<select class="select2_demo_1 form-control" name="partnumber">-->
                                        <!-- <select data-placeholder="Select a Job In Progress..." class="chosen-select" name="partnumber" tabindex="2"> -->
                                        <!--<option value="">-- Select Part --</option>-->
                                        <!--    <?php $__currentLoopData = $parts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    -->
                                        <!--        <option value="<?php echo e($part->id); ?>"><?php echo e($part->partnumber); ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo e($part->description); ?></option>-->
                                        <!--
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
                                        <!--</select>-->
                                        <div classs="form-group">
                                            <input type="text" id="search" name="partnumber" placeholder="Search"
                                                class="form-control" />
                                        </div>
                                        <!-- <div classs="form-group">
                                                <input type="text" id="search-box" name="partnumber" placeholder="Search" class="form-control" />
                                                <div id="suggesstion-box"></div>
                                            </div> -->
                                        <?php if($errors->has('partnumber')): ?>
                                            <p class="text-danger"><?php echo e($errors->first('partnumber')); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="form-group mt-5">
                                        <button type="submit" class="btn btn-custom btn-lg btn-rounded btn-block">
                                            <h2> Start</h2>
                                        </button>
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
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>-->
    <script src="<?php echo e(url('assets/js/bootstrap3-typeahead.js')); ?>"></script>
    <script>
        $(document).ready(function() {
            $('.chosen-select').chosen({
                width: "100%"
            });
            $(".select2_demo_1").select2({
                theme: 'bootstrap4',
            });
            $(".select2_demo_3").select2({
                theme: 'bootstrap4',
                placeholder: "Select a state",
                allowClear: true
            });
        })
    </script>
    <script type="text/javascript">
        var route = "<?php echo e(route('job.autocomplete-search')); ?>";
        $('#search').typeahead({
            source: function(query, process) {
                return $.get(route, {
                    query: query
                }, function(data) {
                    return process(data);
                });
            }
        });
        // AJAX call for autocomplete
        /*$(document).ready(function() {
                $("#search-box").keyup(function() {
                    $.ajax({
                        type: "GET",
                        url: route,
                        data: 'query=' + $(this).val(),
                        beforeSend: function() {
                            $("#search-box").css("background", "#FFF");
                        },
                        success: function(data) {
                            $("#suggesstion-box").show();
                            var response = '';
                            if (data.length > 0) {
                                response += '<ul id="part-search-list" class="typeahead dropdown-menu part-search" role="listbox">';
                            }
                            for (var i = 0; i < data.length;i++) {
                                response += '<li class="dropdown-item part-search-item" style="cursor: pointer;">'+data[i]+'</li>';
                            }
                            $("#suggesstion-box").html(response);
                            $("#search-box").css("background", "#FFF");
                        }
                    });
                });
            });
            //li item on click event
            $(document).on('click','#part-search-list li',function(){
                var listVal = $(this).text();
                if (listVal != undefined && listVal != "") {
                    $("#search-box").val($(this).text());
        	        $("#suggesstion-box").hide();
                }
            })*/
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/job/start.blade.php ENDPATH**/ ?>