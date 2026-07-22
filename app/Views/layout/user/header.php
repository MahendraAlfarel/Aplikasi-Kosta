<?php $session = session(); ?>
<div class="responsive_menu">
    <ul class="main_menu">
        <li><a href="<?= base_url('/'); ?>">Home</a></li>
        <li><a href="<?= base_url('/about'); ?>">About</a></li>
        <li><a href="<?= base_url('/list'); ?>">List Kamar</a></li>
        <li><a href="<?= base_url('/contact'); ?>">Contact</a></li>
        <?php if ($session->get('logged_in')) : ?>
            <li><a href="<?= base_url('/profil'); ?>">Profil</a></li>
            <li><a href="<?= base_url('/logout'); ?>">Logout</a></li>
        <?php else : ?>
            <li><a href="<?= base_url('/registrasi'); ?>">Sign Up</a></li>
            <li><a href="<?= base_url('/login'); ?>">Login</a></li>
        <?php endif; ?>
    </ul> <!-- /.main_menu -->
</div> <!-- /.responsive_menu -->

<header class="site-header clearfix">
    <div class="container">

        <div class="row">

            <div class="col-md-12">

                <div class="pull-left logo">
                    <a href="<?= base_url('/'); ?>">
                        <img src="<?= base_url('img/icon/icon-x.png') ?>" height="39px" weidht="100px">
                    </a>
                </div> <!-- /.logo -->

                <div class="main-navigation pull-right">

                    <nav class="main-nav visible-md visible-lg">
                        <ul class="sf-menu">
                            <?php $uri = service('uri'); ?>
                            <li class="<?= ($uri->getSegment(1) == '') ? 'active' : '' ?>"><a href="<?= base_url('/'); ?>">Home</a>
                            <li class="<?= ($uri->getSegment(1) == 'about') ? 'active' : '' ?>"><a href="<?= base_url('/about'); ?> ">About</a></li>
                            <li class="<?= ($uri->getSegment(1) == 'list') ? 'active' : '' ?>"><a href="<?= base_url('/list'); ?>">List Kamar</a></li>
                            <li class="<?= ($uri->getSegment(1) == 'contact') ? 'active' : '' ?>"><a href="<?= base_url('/contact'); ?>">Contact</a></li>
                            <?php if ($session->get('logged_in')) : ?>
                                <li class="<?= ($uri->getSegment(1) == 'profil') ? 'active' : '' ?>"><a href="<?= base_url('/profil'); ?>">Profil</a></li>
                                <li><a href="<?= base_url('/logout'); ?>" class="list-group-item list-group-item-action list-group-item-primary">Logout</a></li>
                            <?php else : ?>
                                <li><a href="<?= base_url('/registrasi'); ?>" class="list-group-item list-group-item-action list-group-item-primary">Sign Up</a></li>
                                <li><a href="<?= base_url('/login'); ?>" class="list-group-item list-group-item-action list-group-item-primary">Login</a></li>
                            <?php endif; ?>
                        </ul> <!-- /.sf-menu -->
                    </nav> <!-- /.main-nav -->

                    <!-- This one in here is responsive menu for tablet and mobiles -->
                    <div class="responsive-navigation visible-sm visible-xs">
                        <a href="#nogo" class="menu-toggle-btn">
                            <i class="fa fa-bars"></i>
                        </a>
                    </div> <!-- /responsive_navigation -->

                </div> <!-- /.main-navigation -->

            </div> <!-- /.col-md-12 -->

        </div> <!-- /.row -->

    </div> <!-- /.container -->
</header> <!-- /.site-header -->