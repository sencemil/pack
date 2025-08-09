<div class="content mt-5 mb-5" style="min-height: 350px">
    <div class="row justify-content-center">
        <div class="col-md-4" style="border: 1px solid silver;border-radius: 3px;">
        <div class="panel panel-default mt-5 mb-5">
            <div class="panel-body mb-5">
                <div class="text-center">
                <h3><i class="fa fa-lock fa-4x"></i></h3>
                <h2 class="text-center">Yeni Parola Belirle</h2>
                </div>
                <form method="post" class="needs-validation" id="passwordForm" action="<?php echo URL;?>sifredegis/password_complete" novalidate>
                    <div class="input-group">
                        <input type="password" class="input-lg form-control password1" id="validationTooltip01" name="password1" placeholder="Yeni Şifre" autocomplete="off" required/>
                        <button class="btn btn-outline-secondary" type="button" id="button-addon1"><div class="eye-shadow-p1" data="hidden"><i class="fas fa-eye"></i></div></button>
                    </div>
                    <div class="row mt-1 mb-1">
                        <div class="col-sm-6">
                            <small class="opacity-50 text-nowrap">
                            <span id="8char" class="fa fa-times" style="color:#FF0004;"></span> 8 Karakter <br/>
                            <span id="ucase" class="fa fa-times" style="color:#FF0004;"></span> Bir büyük harf
                            </small>
                        </div>
                        <div class="col-sm-6">
                            <small class="opacity-50 text-nowrap">
                            <span id="lcase" class="fa fa-times" style="color:#FF0004;"></span> Bir Küçük Harf <br/>
                            <span id="num" class="fa fa-times" style="color:#FF0004;"></span> Bir rakam
                            </small>
                        </div>
                    </div>
                    <div class="input-group">
                        <input type="password" class="input-lg form-control password2" id="validationTooltip02" name="password2" placeholder="Şifre tekrar" autocomplete="off" required/>
                        <button class="btn btn-outline-secondary" type="button" id="button-addon2"><div class="eye-shadow-p2" data="hidden"><i class="fas fa-eye"></i></div></button>
                    </div>
                    <div class="row mt-1 mb-1">
                        <div class="col-sm-12">
                            <small class="opacity-50 text-nowrap">
                            <span id="pwmatch" class="fa fa-times" style="color:#FF0004;">Şifreler uyuşmuyor.</span>
                            </small>
                        </div>
                    </div>
                    <div class="text-center mt-2">
                        <input type="hidden" name="recover-key" value="<?php echo $this->data['key'];?>">
                        <input type="hidden" name="recover-user" value="<?php echo $this->data['user'];?>">
                        <input type="submit" id="submit-button" class="col-xs-12 btn btn-primary btn-load btn-lg justify-content-center" data-loading-text="Şifre değiştiriliyor..." value="Onayla" disabled/>
                    </div>
                </form>

            </div>
        </div><!--/row-->
        </div>
    </div>
</div>