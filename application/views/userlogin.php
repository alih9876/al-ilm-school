<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#424242"/>
    <title>Login : <?php echo $name; ?></title>
    <link href="<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo(); ?>"
          rel="shortcut icon" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,500">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="<?php echo base_url(); ?>backend/usertemplate/assets/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/css/form-elements.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/css/style.css">
    <link rel="stylesheet"
          href="<?php echo base_url(); ?>backend/usertemplate/assets/css/jquery.mCustomScrollbar.min.css">
    <!--    <style type="text/css">-->
    <!--        body {-->
    <!--            background: linear-gradient(to right, #676767 0, #dadada 100%);-->
    <!--        }-->
    <!---->
    <!--        /*.loginbg {background: #455a64;}*/-->
    <!--        .top-content {-->
    <!--            position: relative;-->
    <!--        }-->
    <!---->
    <!--        .mCSB_scrollTools .mCSB_dragger .mCSB_dragger_bar {-->
    <!--            background: rgb(53, 170, 71);-->
    <!--        }-->
    <!---->
    <!--        .bgoffsetbgno {-->
    <!--            background: transparent;-->
    <!--            border-right: 0 !important;-->
    <!--            box-shadow: 0px 0px 12px rgba(0, 0, 0, 0.29);-->
    <!--            border-radius: 4px;-->
    <!--        }-->
    <!---->
    <!--        .loginradius {-->
    <!--            border-radius: 4px;-->
    <!--        }-->
    <!---->
    <!--        /* .image-layer {-->
    <!--         position: absolute;-->
    <!--         background-color: #999;-->
    <!--         left: 0px;-->
    <!--         top: 0px;-->
    <!--         width: 57%;-->
    <!--         height: 100%;-->
    <!--         background-repeat: no-repeat;-->
    <!--         background-size: cover;-->
    <!--         background-position: center;-->
    <!--     }*/-->
    <!---->
    <!--        /*.image-layer:after {-->
    <!--            content: '';-->
    <!--            position: absolute;-->
    <!--            top: 0;-->
    <!--            background: rgba(0, 0, 0, 0.20);-->
    <!--            width: 100%;-->
    <!--            height: 100%;-->
    <!--        }*/-->
    <!--        /* .col-md-offset-3 { margin-left: 29%;}-->
    <!--        -->
    <!--        @media (max-width: 767px) {-->
    <!--        .col-md-offset-3 {margin-left: 0;}-->
    <!--        }*/-->
    <!--    </style>-->

    <style>
        .background {
            background: #CDCDCD;
            height: 100vh;
            width: 100vw;
            position: relative;
            padding-top: 5vh;
        }

        .bg {
            background: url("<?php echo base_url('backend/usertemplate/assets/img/login_assets/bg.svg'); ?>");
            height: 90vh;
            width: 96vw;
            background-repeat: no-repeat;
            background-size: cover;
            background-origin: border-box;
            background-position: center;
            margin: 0 auto;
            border-radius: 2vw;
        }

        .bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 1vw;
            right: 1vw;
            width: 96vw;
            height: 90vh;
            margin: 5vh auto 5vh auto;
            background-color: rgba(255, 255, 255, 0.2);
            z-index: 0;
            border-radius: 2vw;
        }

        .log-img{
            width: 60%;
            height: 90%;
            object-fit: cover;
            object-position: left;
            margin-left: -2.3vw;
            border-top-left-radius: 2vw;
            border-bottom-left-radius: 2vw;
            position: absolute;
            left: 4vw;
        }

        .left-div {
            height: 90vh;
            border-top-left-radius: 2vw;
            border-bottom-left-radius: 2vw;
        }

        .notice{
            background: rgba(255, 255, 255, 0.9);
            margin: 5vh auto;
            height: 80vh;
            width: 94%;
            border-radius: 2vw;
            padding: 1vw;
        }

        .loginright {
            height: 90% !important;
            max-height: 90% !important;
            padding: 1vw;
        }

        .right-div {
            height: 90vh;
            background: rgba(255, 255, 255, 0.5);
            box-shadow: -30px 0 40px rgba(0, 0, 0, 0.12), 0 30px 40px rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(0.4px) !important;
            border-top-right-radius: 2vw;
            border-bottom-right-radius: 2vw;
        }

        .stars {
            width: 18vw;
            position: absolute;
            top: 1vw;
            left: 4vw;
        }

        .scale {
            width: 14vw;
            position: absolute;
            top: 6vw;
            left: 16vw;
        }

        .bag {
            width: 20vw;
            position: absolute;
            top: 10vw;
            left: 30vw;
        }

        .screen {
            width: 22vw;
            position: absolute;
            top: 14vw;
            left: 10vw;
        }

        .books {
            width: 28vw;
            position: absolute;
            top: 28vw;
            left: 10vw;
        }

        .glass {
            width: 8vw;
            position: absolute;
            top: 22vw;
            left: 28vw;
        }

        .clock {
            width: 12vw;
            position: absolute;
            top: 24vw;
            left: 42vw;
        }

        .plane {
            width: 16vw;
            position: absolute;
            top: 10vw;
            left: 10vw;
        }

        .girl {
            width: 14vw;
            position: absolute;
            top: 8vw;
            right: 1vw;
            transform: scaleX(-1);
        }

        .login-div {
            width: 72%;
            height: 76%;
            margin: 8.4vw 6vw 4vw 2.2vw;
            border-radius: 2vw;
            padding: 0;
            background: white;
            text-align: left;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        .login-heading {
            font-size: 2vw;
            font-weight: 300;
            background: #1DA0E0;
            color: white;
            border-top-right-radius: 1.8vw;
            border-top-left-radius: 1.8vw;
            margin-top: -0.04vw;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.6vw;
            padding: 0.2vw;
        }

        .form-group {
            padding: 0.2vw 2vw;
            font-size: 1.2vw;
            color: #1DA0E0;
            margin: 0;
        }

        .form-group label {
            font-weight: 300;
            width: 100%;
        }

        .form-group input {
            width: 100%;
            border-bottom: 1.6px solid #1DA0E0 !important;
        }

        .form-group input:focus, .form-group input:active {
            border-bottom: 1.6px solid #1DA0E0 !important;
            background: #f6f6f6;
        }

        .form-control-feedback {
            margin-right: 2vw;
        }

        .forgot-link {
            color: #1DA0E0;
            font-weight: 500;
            padding-left: 2vw;
            margin-top: 0.4vw;
            display: block;
        }

        .switch {
            width: 20vw;
            height: 2.2vw;
            border: 1.6px solid #1DA0E0;
            position: absolute;
            top: 5.4vw;
            left: 10vw;
            border-radius: 2vw;
            display: flex;
            align-items: center;
            font-size: 1.2vw;
            z-index: 999;
        }

        .switch-item.active {
            color: white !important;
            background: #1DA0E0;
            cursor: pointer;
            transition: 0.2s;
        }

        .switch-item.active:hover {
            color: white !important;
            background: #1DA0E0;
            cursor: pointer;
            transition: 0.2s;
        }

        .switch-item {
            width: 50%;
            color: #1DA0E0;
            text-align: center;
            height: 100%;
            border-radius: 1.8vw;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .switch-item:hover, .switch-item:active {
            cursor: pointer;
            transition: all 0.5s ease;
            text-shadow: 0 0 .65px #1DA0E0, 0 0 .65px #1DA0E0;
            color: #1DA0E0 !important;
        }

        .btn-submit {
            background: #1DA0E0 !important;
            color: white !important;
            font-weight: 400 !important;
            width: 100%;
            margin-top: 1vw !important;
        }

        .btn-submit:hover {
            background: #036494 !important;
        }

        .error {
            display: block;
            margin: 0;
            padding: 0.4vw 0;
            font-size: 1vw;
        }

        .logo {
            position: absolute;
            width: 10vw;
            top: 1.2vw;
            right: 22vw;
        }

    </style>


</head>

<body>
<!--<div class="image-layer"></div>-->
<!--<div class="top-content">-->
<!---->
<!--    <div class="inner-bg">-->
<!---->
<!--        <div class="container">-->
<!--            <div class="row">-->
<!--                --><?php
//                $empty_notice = 0;
//                $offset = "";
//                $bgoffsetbg = "bgoffsetbg";
//                $bgoffsetbgno = "";
//                if (empty($notice)) {
//                    $empty_notice = 1;
//                    $offset = "col-md-offset-4";
//                    $bgoffsetbg = "";
//                    $bgoffsetbgno = "bgoffsetbgno";
//
//
//                }
//                ?>
<!--                <div class="--><?php //echo $bgoffsetbg; ?><!--">-->
<!---->
<!--                    <div class="col-lg-4 col-md-4 col-sm-12 nopadding --><?php //echo $bgoffsetbgno; ?>
<!--                                -->
<!--                        --><?php //echo $offset; ?><!--">-->
<!--                        <div class="loginbg loginradius login390">-->
<!--                            <div class="form-top">-->
<!--                                <div class="form-top-left logowidth">-->
<!--                                    <img src="--><?php //echo base_url(); ?><!--uploads/school_content/admin_logo/--><?php //$this->setting_model->getAdminlogo(); ?><!--"/>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="form-bottom">-->
<!--                                <h3 class="font-white">-->
<!--                                    --><?php //echo $this->lang->line('user_login'); ?><!--</h3>-->
<!--                                --><?php
//                                if (isset($error_message)) {
//                                    echo "<div class='alert alert-danger'>" . $error_message . "</div>";
//                                }
//                                ?>
<!--                                --><?php
//                                if ($this->session->flashdata('message')) {
//                                    echo "<div class='alert alert-success'>" . $this->session->flashdata('message') . "</div>";
//                                };
//                                ?>
<!--                                <form action="--><?php //echo site_url('site/userlogin') ?><!--" method="post">-->
<!--                                    --><?php //echo $this->customlib->getCSRF(); ?>
<!--                                    <div class="form-group has-feedback">-->
<!--                                        <label class="sr-only" for="form-username">-->
<!--                                            --><?php //echo $this->lang->line('username'); ?><!--</label>-->
<!--                                        <input type="text" name="username"-->
<!--                                               placeholder="--><?php //echo $this->lang->line('username'); ?><!--"-->
<!--                                               class="form-username form-control" id="email">-->
<!--                                        <span class="fa fa-envelope form-control-feedback"></span>-->
<!--                                        <span class="text-danger">--><?php //echo form_error('username'); ?><!--</span>-->
<!--                                    </div>-->
<!--                                    <div class="form-group has-feedback">-->
<!--                                        <input type="password" name="password"-->
<!--                                               placeholder="--><?php //echo $this->lang->line('password'); ?><!--"-->
<!--                                               class="form-password form-control" id="password">-->
<!--                                        <span class="fa fa-lock form-control-feedback"></span>-->
<!--                                        <span class="text-danger">--><?php //echo form_error('password'); ?><!--</span>-->
<!--                                    </div>-->
<!--                                    <button type="submit" class="btn">-->
<!--                                        --><?php //echo $this->lang->line('sign_in'); ?><!--</button>-->
<!--                                </form>-->
<!---->
<!--                                <p><a href="--><?php //echo site_url('site/ufpassword') ?><!--" class="forgot"> <i class="fa fa-key"></i> --><?php //echo $this->lang->line('forgot_password'); ?><!--</a></p>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    --><?php //if (!$empty_notice) {
//                        ?>
<!--                        <div class="col-lg-8 col-sm-8 col-sm-12">-->
<!--                            <h3 class="h3">--><?php //echo $this->lang->line('what_is_new_in'); ?>
<!--                                --><?php //echo $school['name']; ?><!--</h3>-->
<!--                            <div class="loginright mCustomScrollbar">-->
<!--                                <div class="messages">-->
<!--                                    --><?php
//                                    foreach ($notice as $notice_key => $notice_value) {
//                                        ?>
<!--                                        <h4>--><?php //echo $notice_value['title']; ?><!--</h4>-->
<!--                                        --><?php
//                                        $string = ($notice_value['description']);
//                                        $string = strip_tags($string);
//                                        if (strlen($string) > 100) {
//
//                                            // truncate string
//                                            $stringCut = substr($string, 0, 100);
//                                            $endPoint = strrpos($stringCut, ' ');
//
//                                            //if the string doesn't contain any space then it will cut without word basis.
//                                            $string = $endPoint ? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
//                                            $string .= '... <a class=more href="' . site_url('read/' . $notice_value['slug']) . '" target="_blank">Read More</a>';
//                                        }
//                                        echo '<p>' . $string . '</p>';
//                                        ?>
<!--                                        <div class="logdivider"></div>-->
<!--                                        --><?php
//                                    }
//                                    ?>
<!--                                </div>-->
<!--                            </div>-->
<!--                            <img src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/backgrounds/bg3.jpg" class="img-responsive"-->
<!--                                 style="border-radius:4px;"/>-->
<!--                        </div> /col-lg-6-->
<!--                        --><?php
//                    }
//                    ?>
<!---->
<!--                    <div class="col-md-6 col-sm-12 discover">-->
<!--                        <img src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/backgrounds/discover.png">-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<div class="background">
    <div class="container-fluid bg">
        <img class="log-img" src="<?php echo base_url(); ?>backend/usertemplate/assets/img/login_assets/Background.svg" alt="">
        <div class="row">
            <div class="col-md-6 left-div">
<!--                <img class="stars" src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/login_assets/stars.svg"-->
<!--                     alt="">-->
<!--                <img class="scale" src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/login_assets/scale.svg"-->
<!--                     alt="">-->
<!--                <img class="bag" src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/login_assets/bag.svg"-->
<!--                     alt="">-->
<!--                <img class="books" src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/login_assets/books.svg"-->
<!--                     alt="">-->
<!--                <img class="screen"-->
<!--                     src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/login_assets/screen.svg" alt="">-->
<!--                <img class="glass"-->
<!--                     src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/login_assets/magnifying_glass.svg"-->
<!--                     alt="">-->
<!--                <img class="clock" src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/login_assets/clock.svg"-->
<!--                     alt="">-->
<!--                <img class="plane"-->
<!--                     src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/login_assets/paper_plane.svg" alt="">-->
<!---->
                <?php if (!$empty_notice) {
                    ?>
                    <div class="notice">
                        <h3 class="h3"><?php echo $this->lang->line('what_is_new_in'); ?>
                            <?php echo $school['name']; ?></h3>
                        <div class="loginright mCustomScrollbar">
                            <div class="messages">
                                <?php
                                foreach ($notice as $notice_key => $notice_value) {
                                    ?>
                                    <h4><?php echo $notice_value['title']; ?></h4>
                                    <?php
                                    $string = ($notice_value['description']);
                                    $string = strip_tags($string);
                                    if (strlen($string) > 100) {

                                        // truncate string
                                        $stringCut = substr($string, 0, 100);
                                        $endPoint = strrpos($stringCut, ' ');

                                        //if the string doesn't contain any space then it will cut without word basis.
                                        $string = $endPoint ? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
                                        $string .= '... <a class=more href="' . site_url('read/' . $notice_value['slug']) . '" target="_blank">Read More</a>';
                                    }
                                    echo '<p>' . $string . '</p>';
                                    ?>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
<!--                        <img src="--><?php //echo base_url(); ?><!--backend/usertemplate/assets/img/backgrounds/bg3.jpg" class="img-responsive"-->
<!--                             style="border-radius:4px;"/>-->
                    </div>
                    <?php
                }
                ?>
            </div>
            <div class="col-md-6 right-div">
                <div class="switch">
                    <a href="#" class="switch-item student active">User</a>
                    <a href="<?php echo base_url(); ?>/site/login" class="switch-item teacher">Admin</a>
                </div>
                <?php
                if (isset($error_message)) {
                    echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                }
                ?>
                <?php
                if ($this->session->flashdata('message')) {
                    echo "<div class='alert alert-success'>" . $this->session->flashdata('message') . "</div>";
                };
                ?>
                <form class="login-div" action="<?php echo site_url('site/userlogin') ?>" method="post">
                    <?php echo $this->customlib->getCSRF(); ?>
                    <h1 class="login-heading">USER LOGIN</h1>
                    <div class="form-group has-feedback">
                        <label for="form-username">User Name</label><br>
                        <input type="text" name="username" id="email"><br>
                        <span class="fa fa-envelope form-control-feedback"></span>
                        <span class="text-danger error"><?php echo form_error('username'); ?></span>
                    </div>
                    <div class="form-group has-feedback">
                        <label for="password">Password</label><br>
                        <input type="password" name="password" id="password"><br>
                        <span class="fa fa-lock form-control-feedback"></span>
                        <span class="text-danger error"><?php echo form_error('password'); ?></span>
                    </div>
                    <a class="forgot-link" href="<?php echo site_url('site/ufpassword') ?>"><i
                                class="fa fa-key"></i> <?php echo $this->lang->line('forgot_password'); ?></a><br>
                    <div class="form-group">
                        <button class="btn btn-submit"
                                type="submit"><?php echo $this->lang->line('sign_in'); ?></button>
                    </div>
                </form>
                <img class="girl" src="<?php echo base_url(); ?>backend/usertemplate/assets/img/login_assets/girl.png"
                     alt="">
                <!--                <img  class="logo" src="https://boys-wah-college.wca.edu.pk/uploads/school_content/logo/front_logo-5ee87bba005c95.51276518.jpg"/>-->
                <img class="logo"
                     src="<?php echo base_url(); ?>uploads/school_content/admin_logo/<?php $this->setting_model->getAdminlogo(); ?>"/>

            </div>
        </div>
    </div>
</div>


<script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery-1.11.1.min.js"></script>
<script src="<?php echo base_url(); ?>backend/usertemplate/assets/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery.backstretch.min.js"></script>
<script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery.mCustomScrollbar.min.js"></script>
<script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery.mousewheel.min.js"></script>
</body>
</html>
<script type="text/javascript">
    $(document).ready(function () {
        // var base_url = '<?php //echo base_url(); ?>';
        // $.backstretch([
        //     base_url + "backend/usertemplate/assets/img/backgrounds/user15.jpg"
        // ], {duration: 3000, fade: 750});
        $('.login-form input[type="text"], .login-form input[type="password"], .login-form textarea').on('focus', function () {
            $(this).removeClass('input-error');
        });
        $('.login-form').on('submit', function (e) {
            $(this).find('input[type="text"], input[type="password"], textarea').each(function () {
                if ($(this).val() == "") {
                    e.preventDefault();
                    $(this).addClass('input-error');
                } else {
                    $(this).removeClass('input-error');
                }
            });
        });
    });
</script>