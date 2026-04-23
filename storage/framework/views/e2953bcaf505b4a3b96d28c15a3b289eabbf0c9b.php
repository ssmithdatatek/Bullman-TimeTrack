
<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Time Track</title>

    <link href="<?php echo e(url('assets/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(url('assets/font-awesome/css/font-awesome.css')); ?>" rel="stylesheet">

    <link href="<?php echo e(url('assets/css/animate.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(url('assets/css/style.css')); ?>" rel="stylesheet">

</head>

<body class="gray-bg d-flex align-items-center">

    <div class="middle-box text-center loginscreen animated fadeInDown" style="padding-top: 0;">
            <div>
                <h3 style="font-size: 40px;">Login</h3>
            </div>
            <?php if($errors->has('error')): ?>
                <p class="text-danger"><?php echo e($errors->first('error')); ?></p>
            <?php endif; ?>
            <form class="m-t" role="form" action="<?php echo e(route('login')); ?>" method="post">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <input type="text" autocomplete="off" id="username" name="username" class="form-control" placeholder="User Name">
                    <?php if($errors->has('username')): ?>
                        <p class="text-danger"><?php echo e($errors->first('username')); ?></p>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <input type="password" autocomplete="off" id="password" name="password" class="form-control" placeholder="Password">
                    <?php if($errors->has('password')): ?>
                        <p class="text-danger"><?php echo e($errors->first('password')); ?></p>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary block full-width m-b">Login</button>
            </form>
    </div>

    <!-- Mainly scripts -->
    <script src="<?php echo e(url('assets/js/jquery-3.1.1.min.js')); ?>"></script>
    <script src="<?php echo e(url('assets/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(url('assets/js/bootstrap.js')); ?>"></script>
</body>

</html>
<?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/auth/login.blade.php ENDPATH**/ ?>