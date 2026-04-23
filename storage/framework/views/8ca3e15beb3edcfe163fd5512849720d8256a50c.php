<nav class="navbar-default navbar-static-side" role="navigation">
    <div class="sidebar-collapse">
        <ul class="nav metismenu" id="side-menu">
            <li class="nav-header">
                <div class="text-center">
                    <img alt="image" style="width:100%; padding: 10px;" src="<?php echo e(url('assets/img/logo2.png')); ?>" />
                </div>
                <div class="dropdown profile-element mt-4">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="block m-t-xs font-bold"><?php echo e(Auth::user()->name); ?></span>
                        <span class="text-muted text-xs block"><?php echo e(Auth::user()->role); ?> <b class="caret"></b></span>
                    </a>
                    <ul class="dropdown-menu animated fadeInRight m-t-xs">
                        <!-- <li><a class="dropdown-item" href="profile.html">Profile</a></li> -->
                        <li class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('logout')); ?>">Logout</a></li>
                    </ul>
                </div>
                <!-- <div class="logo-element">
                    Track
                </div> -->
            </li>
            <?php if(Auth::user()->role == 'Admin'): ?>
                <li <?php if($active_main == 'user'): ?> class="active" <?php endif; ?>>
                    <a href="#"><i class="fa fa-user"></i> <span class="nav-label">User Management</span> <span
                            class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li <?php if($active_sub == 'user_create'): ?> class="active" <?php endif; ?>><a
                                href="<?php echo e(route('user.create')); ?>">Add User</a></li>
                        <li <?php if($active_sub == 'user_list'): ?> class="active" <?php endif; ?>><a
                                href="<?php echo e(route('user.list')); ?>">User List</a></li>
                    </ul>
                </li>
                <li <?php if($active_main == 'machine'): ?> class="active" <?php endif; ?>>
                    <a href="<?php echo e(route('machine.list')); ?>"><i class="fa fa-flask"></i> <span
                            class="nav-label">Machine</span></a>
                </li>
                <li <?php if($active_main == 'part'): ?> class="active" <?php endif; ?>>
                    <a href="<?php echo e(route('part.list')); ?>"><i class="fa fa-sitemap"></i> <span class="nav-label">Part</span>
                    </a>
                </li>
            <?php endif; ?>
            <li <?php if($active_main == 'job'): ?> class="active" <?php endif; ?>>
                <a href="#"><i class="fa fa-th-large"></i> <span class="nav-label">Job</span> </a>
                <ul class="nav nav-second-level">
                    <li <?php if($active_sub == 'job_manage'): ?> class="active" <?php endif; ?>><a
                            href="<?php echo e(route('job.manage')); ?>">Manage Job</a></li>
                    <!-- <li <?php if($active_sub == 'job_progress'): ?> class="active" <?php endif; ?>><a href="<?php echo e(route('job.progress')); ?>">Job progress</a></li> -->
                    <li <?php if($active_sub == 'job_progress'): ?> class="active" <?php endif; ?>><a
                            href="<?php echo e(route('job.progress')); ?>">Job Timer</a></li>
                    <?php if(Auth::user()->role == 'Admin'): ?>
                        <!-- <li <?php if($active_sub == 'job_process'): ?> class="active" <?php endif; ?>><a href="<?php echo e(route('job.process')); ?>">All Process Jobs</a></li> -->
                        <li <?php if($active_sub == 'job_process'): ?> class="active" <?php endif; ?>><a
                                href="<?php echo e(route('job.process')); ?>">Jobs</a></li>
                    <?php endif; ?>
                </ul>
            </li>
            <?php if(Auth::user()->role == 'Admin'): ?>
            <li <?php if($active_main == 'upload_timesheet'): ?> class="active" <?php endif; ?>>
                <a href="#"><i class="fa fa-upload"></i> <span class="nav-label">Upload</span> <span
                        class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                    <li <?php if($active_sub == 'upload_timesheet_sub'): ?> class="active" <?php endif; ?>>
                        <a href="<?php echo e(route('upload.timesheet')); ?>">Timesheet</a>
                    </li>
                </ul>
            </li>
            <?php endif; ?>
            <li <?php if($active_main == 'report'): ?> class="active" <?php endif; ?>>
                <a href="#"><i class="fa fa-files-o"></i> <span class="nav-label">Report</span> <span
                        class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                    <!-- <li <?php if($active_sub == 'report_employee'): ?> class="active" <?php endif; ?>><a href="<?php echo e(route('report.employee')); ?>">Employee Production Report</a></li> -->
                    <li <?php if($active_sub == 'report_partnumber'): ?> class="active" <?php endif; ?>><a
                            href="<?php echo e(route('report.partnumber')); ?>">Production Report</a></li>
                    <li <?php if($active_sub == 'report_partnumberStandard'): ?> class="active" <?php endif; ?>><a
                            href="<?php echo e(route('report.partnumberStandard')); ?>">Standard Production Report</a></li>
                    <li <?php if($active_sub == 'report_timesheet'): ?> class="active" <?php endif; ?>><a
                            href="<?php echo e(route('report.timesheet')); ?>">Timesheet Report</a></li>
                    <li <?php if($active_sub == 'report_timesheetStandard'): ?> class="active" <?php endif; ?>><a
                            href="<?php echo e(route('report.timesheetStandard')); ?>">Standard Timesheet Report</a></li>
                </ul>
            </li>
            <?php if(Auth::user()->role == 'Admin'): ?>
                <li <?php if($active_main == 'setting'): ?> class="active" <?php endif; ?>>
                    <a href="<?php echo e(route('setting.create')); ?>"><i class="fa fa-cog"></i> <span
                            class="nav-label">Setting</span></a>
                </li>
            <?php endif; ?>
        </ul>

    </div>
</nav>
<?php /**PATH /home/b06u07l08mann/public_html/TimeTrack/resources/views/includes/sidebar.blade.php ENDPATH**/ ?>