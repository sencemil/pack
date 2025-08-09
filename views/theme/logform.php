<div class="container col-xl-10 col-xxl-8 px-2 py-3">
    <div class="row align-items-center g-lg-5 py-5">
        <div class="col-lg-7 text-center text-lg-start">
            <div class="register-image">
                <a href="<?php echo URL?>"?><img src="<?php echo PATH_THEME.'images/tekno_mini.png'?>" class="d-block w-100" alt="Teknotolia Logo"></a>
            </div>
        </div>
        <div class="col-md-10 mx-auto col-lg-4">
            <div class="signin-form">
                <h2 class="form-title">Giriş Yap</h2>
                <form action="<?php echo URL; ?>giris_yap/run" method="POST" class="register-form" id="login-form">
                    <div class="form-group">
                        <label for="email"><i class="zmdi zmdi-lock-outline"></i></label>
                        <input type="text" name="your_name" class="form-control" id="validationTooltip01" placeholder="E-mail adresi" required/>
                    </div>
                    <div class="form-group">
                        <label for="your_pass"><i class="zmdi zmdi-lock-outline"></i></label>
                        <input type="password" name="your_pass" class="form-control" id="validationTooltip02" placeholder="Şifre" required/>
                    </div>
                    <div class="row mt-3 mb-1">
                    <div class="col-md-7">
                    <div class="form-group">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Beni Hatırla</label>
                        </div>
                    </div>
                    </div>
                    </div>
                    
                    <div id="liveToast" class="toast align-items-center text-white bg-danger border-0 m-2" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
                        <div class="d-flex">
                            <div class="toast-body"><?=isset($this->info)? $this->info:'';?></div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>

                    <div class="form-group form-button mt-2">
                        <input type="submit" name="signin" id="signin" class="form-control btn-primary btn-primary-lg" value="Oturum Aç"/>
                    </div>
                </form>
                </div>
            <div class="col-md-12 mt-3">
                <div class="row align-items-center">
                    <div class="col text-left">
                        <a class="text-decoration-none" href="<?php echo URL.'sifre_al'?>">Parolamı Unuttum</a>
                    </div>
                    <div class="col text-end">
                        <a class="text-decoration-none" href="<?php echo URL.'uye_ol'?>">Üye Ol</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
