<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="tr" xml:lang="tr" data-bs-theme="<?= Session::get('default_theme');?>">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="x-ua-compatible" content="IE=10"/>
    <link rel="shortcut icon" href="<?php echo PATH_THEME;?>images/eym_logo.png">

    <title><?=(isset($this->title)) ? $this->title : 'CMS'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <!--<link rel="stylesheet" href="<?php echo PATH_THEME;?>css/select2.min.css">
    <link rel="stylesheet" href="<?php echo PATH_THEME;?>css/select2-bootstrap-5-theme.min.css">-->
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Noto Sans'>
    <link rel="stylesheet" href="<?php echo PATH_THEME;?>css/jquery-ui.css">
    <link rel="stylesheet" href="<?php echo PATH_THEME;?>css/jquery-confirm.min.css">
    <link rel="stylesheet" href="<?php echo PATH_THEME;?>css/jquery.notifyBar.css">
    <link rel="stylesheet" href="<?php echo PATH_THEME;?>css/jquery.minicolors.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    

    <?php if (isset($this->css)) {
      echo $this->css;
    } ?>
<?php 
if (isset($this->title)) { 
  if ($this->title!='CMS Title Null Fill SERVER_INFO Values') {

if (!isset($this->user)) {
  echo 'Kullanıcı bilgileri tanımlanmamış';
  die();
} else {
  $user=$this->user;
}?>
<style>

.fa-moon::before {
  content: url("<?php echo PATH_THEME.'images/fa-moon.svg'?>");
  -moz-osx-font-smoothing: grayscale;
  -webkit-font-smoothing: antialiased;
  display: inline-block;
  font-style: normal;
  font-variant: normal;
  text-rendering: auto;
  line-height: 1;
  width: .75em;
  height: .75em;
  vertical-align: -0.075em;
}
.fa-sun::before {
  content: url("<?php echo PATH_THEME.'images/fa-sun.svg'?>");
  -moz-osx-font-smoothing: grayscale;
  -webkit-font-smoothing: antialiased;
  display: inline-block;
  font-style: normal;
  font-variant: normal;
  text-rendering: auto;
  line-height: 1;
  width: .75em;
  height: .75em;
  vertical-align: -0.075em;
}
.fa-pen-to-square::before {
  content: url("<?php echo PATH_THEME.'images/fa-pen-to-square.svg'?>");
  -moz-osx-font-smoothing: grayscale;
  -webkit-font-smoothing: antialiased;
  display: inline-block;
  font-style: normal;
  font-variant: normal;
  text-rendering: auto;
  line-height: 1;
  width: .75em;
  height: .75em;
  vertical-align: -0.075em;
}
.fa-sign-out-alt::before {
  content: url("<?php echo PATH_THEME.'images/fa-sign-out-alt.svg'?>");
  -moz-osx-font-smoothing: grayscale;
  -webkit-font-smoothing: antialiased;
  display: inline-block;
  font-style: normal;
  font-variant: normal;
  text-rendering: auto;
  line-height: 1;
  width: .75em;
  height: .75em;
  vertical-align: -0.075em;
}
.fa-unlock::before {
  content: url("<?php echo PATH_THEME.'images/fa-unlock.svg'?>");
  -moz-osx-font-smoothing: grayscale;
  -webkit-font-smoothing: antialiased;
  display: inline-block;
  font-style: normal;
  font-variant: normal;
  text-rendering: auto;
  line-height: 1;
  width: .75em;
  height: .75em;
  vertical-align: -0.075em;
}
.fa-check::before {
  content: url("<?php echo PATH_THEME.'images/fa-check.svg'?>");
  -moz-osx-font-smoothing: grayscale;
  -webkit-font-smoothing: antialiased;
  display: inline-block;
  font-style: normal;
  font-variant: normal;
  text-rendering: auto;
  line-height: 1;
  width: .9em;
  height: .9em;
  vertical-align: -0.075em;
}
</style>
</head>
<nav class="navbar fixed-top navbar-expand-sm py-3 navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?php echo URL.'dashboard'?>">
      <img src="<?php echo PATH_THEME.'images/dashlogo.png'?>" style="background-color:white;width:86px;height:36px;"/>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <?php
        if ($user['user_level']=='admin' || $user['user_level']=='moderator' || $user['user_level']=='quailty') { 
          include('head_ad_user.php');
        } else {?>
          <ul class="navbar-nav mb-2 mb-lg-0">
          </ul>
        <?php } ?>
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <div class="btn-group dropstart">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <img src="<?php echo PATH_THEME.'images/icons8-account-48.png'?>" title="<?=(isset($this->user['userName'])) ? $this->user['userName'] : 'userNotFound'; ?>">
                <b class="caret"></b>
            </a>

            <ul class="dropdown-menu">  
                <li><a class="dropdown-item dark-theme" href="<?php echo URL.'eyrp/setSelectedTheme'?>"><i class="fa-moon"></i> Gece Teması <div class="dark-checked"><i class="fa-check"></i></div></a></li>
                <li><a class="dropdown-item light-theme" href="<?php echo URL.'eyrp/setSelectedTheme'?>"><i class="fa-sun"></i> Gündüz Teması <div class="light-checked"><i class="fa-check"></i></div></a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?php echo URL?>mesajlar"><i class="fa-pen-to-square"></i> Gelen Kutusu</a></li>
                <li><a class="dropdown-item" href="<?php echo URL; ?>change_password"><i class="fa-unlock"></i> Şifre Değiştir</a></li>
                <li><a class="dropdown-item" href="<?php echo URL; ?>logout"><i class="fa-sign-out-alt"></i> Çıkış</a></li>
            </ul>
          </div>
        </li>
      </ul>
    </div>
  </div>

</nav>
<?php } } ?>
<div class="container">
