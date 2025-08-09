<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="tr" xml:lang="tr">
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta http-equiv="x-ua-compatible" content="IE=10"/>
<title><?=(isset($this->title)) ? $this->title : 'CMS'; ?></title>
<link rel="stylesheet" type="text/css" href="<?php echo URL.'views/theme/css/login.css';?>" media="screen" />
</head>
<body>
<div class="wrap">
	<div id="content">
		<div id="main">
			<div class="full_w">
				<form action="<?php echo URL; ?>admin/login/run" method="post">
					<label for="login">Kullanıcı Adı:</label>
					<input id="login" name="username" class="text" />
					<label for="pass">Şifre:</label>
					<input id="pass" name="password" type="password" class="text" />
					<div class="message-area"><?= isset($this->message)? $this->message:''?></div>
					<div class="sep"></div>
					<div class="g-recaptcha" data-sitekey="6LfnQvYqAAAAAIOH9EMids-53nlS52OfJO5u8dpE"></div>
					<input type="hidden" name="location" value="<?= isset($this->rtrnTo)? $this->rtrnTo:null?>"/>
					<button type="submit" class="ok" style="margin-top: 10px;">Yönet</button>
				</form>
			</div>
			<div class="footer">&raquo; EYRP Admin Panel</div>
		</div>
	</div>
</div>
<script src='https://www.google.com/recaptcha/api.js'></script>
</body>
</html>

