<div class="container mt-5 mb-5" style="min-height: 350px">
    <div class="row justify-content-center">
        <div class="col-md-4" style="border: 1px solid silver;border-radius: 3px;">
            <div class="panel panel-default mt-5">
                <div class="panel-body mb-5">
                    <div class="text-center">
                        <h3><i class="fa fa-lock fa-4x"></i></h3>
                        <h2 class="text-center">Şifremi Unuttum?</h2>
                        <p>Şifrenizi sıfırlayın.</p>
                        <div class="panel-body">

                            <form action="<?php echo URL;?>sifredegis/user_sendpass" id="register-form" role="form" autocomplete="off" class="needs-validation" method="post" novalidate>

                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>
                                        <input type="email" id="validationTooltip01" name="registered-email" placeholder="Kayıtlı Email Adresiniz" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group mt-2">
                                    <input name="recover-submit" class="btn btn-lg btn-primary btn-block" value="Şifre Sıfırla" type="submit">
                                </div>

                                <input type="hidden" class="hide" name="token" id="token" value="">
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>