<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php echo SERVER_INFO?></title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?php echo SITE_THEME?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo SITE_THEME?>assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?php echo SITE_THEME?>assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?php echo SITE_THEME?>assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?php echo SITE_THEME?>assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?php echo SITE_THEME?>assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Green
  * Template URL: https://bootstrapmade.com/green-free-one-page-bootstrap-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

<header id="header" class="header sticky-top">

<div class="topbar d-flex align-items-center accent-background">
  <div class="container d-flex justify-content-center justify-content-md-between">
    <div class="contact-info d-flex align-items-center">
      <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:info@ebruliplastik.com">info@ebruliplastik.com</a></i>
      <i class="bi bi-phone d-flex align-items-center ms-4"><span>+9 0545 123 44 55</span></i>
    </div>
    <div class="social-links d-none d-md-flex align-items-center">
      <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
      <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
      <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
      <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
    </div>
  </div>
</div><!-- End Top Bar -->

<div class="branding d-flex align-items-cente">

  <div class="container position-relative d-flex align-items-center justify-content-between">
    <a href="index.html" class="logo d-flex align-items-center">
      <img src="<?php echo SITE_THEME?>assets/img/logo.png" alt="">
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <?php if(isset($this->pageData) && !empty($this->pageData)):?>
        <?php foreach($this->pageData as $val):?>
          <?php if($val['is_category']==1):?>
          <li class="dropdown"><a href="<?php echo URL.$val['slug']?>"><span><?php echo mb_strtoupper($val['title'],'UTF-8')?></span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <?php foreach($this->category as $cat):
                if ($cat['page_id']==$val['page_id']):
                ?>
              <li class="dropdown"><a href="<?php echo URL.'categories/'.$cat['catLink']?>"><span><?php echo $cat['ad']?></span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <?php foreach($cat['subCategories'] as $sub):?>
                  <li><a href="<?php echo URL.'categories/'.$sub['catLink']?>"><?php echo $sub['ad']?></a></li>
                  <?php endforeach;?>
                </ul>
              </li>
              <?php endif;endforeach;?>
            </ul>
          </li>
          <?php else:?>
            <li><a href="<?php echo URL.$val['slug']?>" <?php echo($this->url==$val['slug'])? 'class="active"':''?>><?php echo mb_strtoupper($val['title'],'UTF-8')?></a></li>
          <?php endif;?>  
        <?php endforeach;?>
        <?php endif;?>
        <li><a href="<?php echo URL.'tr'?>"><img src="<?php echo SITE_THEME?>assets/img/tr-flag.png"/>&nbsp;Türkçe</a></li>
        <li><a href="<?php echo URL.'en'?>"><img src="<?php echo SITE_THEME?>assets/img/en-flag.png"/>&nbsp;English</a></li>        
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

  </div>

</div>

</header>
