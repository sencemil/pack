<div class="container mt-3">
    <div class="row">
        <h3>Personel Kartları</h2>
        <div class="col-md-12" style="border:1px solid silver;padding:10px 10px;">
            <div class="btn btn-warning btn-new-eleman mb-2"><img src="<?php echo PATH_THEME.'images/new_user.png'?>"/> Yeni </div>
            <div class="btn btn-danger btn-save-eleman mb-2" data-url="<?php echo URL.'personel/save_eleman_data'?>"><img src="<?php echo PATH_THEME.'images/save_.png'?>"/> Kaydet</div>
            <div class="btn btn-success btn-get-workday-time mb-2" data-url="<?php echo URL.'personel/get_workday_time'?>"><img src="<?php echo PATH_THEME.'images/clock_48px.png'?>"/> Giriş Çıkış Hareketleri</div>
            <div class="btn btn-secondary btn-get-person-salary mb-2" data-url="<?php echo URL.'personel/get_person_salaries'?>"><img src="<?php echo PATH_THEME.'images/request_money_48px.png'?>"/> Maaş Hareketleri</div>
            <div class="btn btn-primary btn-get-person-permit mb-2" data-url="<?php echo URL.'personel/get_person_permits'?>"><img src="<?php echo PATH_THEME.'images/pay_date_48px.png'?>"/> Yıllık İzin Takip</div>
            <div class="btn btn-outline-dark btn-get-job-inout-xls mb-2" data-url="<?php echo URL.'personel/read_machine_code'?>"><img src="<?php echo PATH_THEME.'images/input_48px.png'?>"/> Kartlı Sistemden Veri Aktar</div>
            <div class="btn btn-outline-dark get-user-account mb-2" data-url="<?php echo URL.'personel/read_user_account'?>"><img src="<?php echo PATH_THEME.'images/icons8-account-48.png'?>">Kullanıcı Hesapları</div>
        </div>
    </div>
    <form id="eleman-data" method="POST" class="needs-validation" action="" autocomplete="off" novalidate>   
    <div class="row">
       <div class="col-md-6" style="border:1px solid silver;padding: 12px 3px;">
            <?php foreach ($this->eleman as $val) { ?>
            <table class="table table-sm table-left mt-2" 
                   data-wurl="<?php echo URL.'personel/save_holiday'?>"
                   data-rurl="<?php echo URL.'personel/get_holiday'?>"
                   data-imgpath="<?php echo PATH_THEME.'images/person/'?>"
                   data-holidays="<?php echo base64_encode($this->holidays);?>">
                <tbody>
                
                <tr>
                    <td rowspan="5">
                        <img class="person-photo" data-url="<?php echo URL.'personel/load_person_photo'?>" src="<?php echo PATH_THEME.'images/person/'.$val['user_photo_data']?>" width="80px">
                        <div class="col"><div class="btn btn-primary btn-add-job" data-url="<?php echo URL.'personel/get_job_params'?>">Görev ve Hesap</div></div>
                    </td>
                </tr>

                <tr>
                    <td colspan="3"><div class="cool-blue-label"> Adı</div></td>
                </tr>
                <tr>
                    <td colspan="3">
                        <input type="text" name="person_ad" class="form-control form-control-sm text-uppercase person_ad" value="<?php echo $val['person_ad'];?>">
                        <input type="hidden" name="person_uuid" class="person_uuid" value="<?php echo $val['person_uuid']?>">
                    </td>
                </tr>
                <tr>    
                    <td colspan="3"><div class="cool-blue-label">Soyadı </div></td>
                </tr>
                <tr>
                    <td colspan="3"><input type="text" name="person_soyad" class="form-control form-control-sm text-uppercase person_soyad" value="<?php echo $val['person_soyad'];?>"></td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-blue-label">Uyruğu</div>
                    </td>
                    <td>
                    <input type="text" name="person_uyruk" class="form-control form-control-sm person_uyruk" value="<?php echo $val['person_uyruk']?>"></td>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="cool-blue-label">Vatandaşlık Numarası</div>
                    </td>
                    <td>
                    <input type="text" name="person_citizen_no" class="form-control form-control-sm person_citizen_no" value="<?php echo $val['person_citizen_no']?>"></td>
                    </td>
                </tr>
                
                <tr>
                    <td>
                        <div class="cool-blue-label">Doğum Tarihi</div>
                    </td>
                    <td>
                    <input type="text" name="person_dogum_tar" class="form-control form-control-sm person_dogum_tar" value="<?php echo $val['person_dogum_tar']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-blue-label">Doğum Yeri</div>
                    </td>
                    <td>
                    <input type="text" name="person_dogum_yer" class="form-control form-control-sm person_dogum_yer" value="<?php echo $val['person_dogum_yer']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-blue-label">Baba Adı</div>
                    </td>
                    <td>
                    <input type="text" name="person_baba_adi" class="form-control form-control-sm person_baba_adi" value="<?php echo $val['person_baba_adi']?>"></td>
                    </td>
                </tr>
                <tr>
                    <td><div class="cool-green-label"> İşe Giriş Tarihi</div></td>
                    <td><input type="text" name="person_ise_giris" class="form-control form-control-sm person_ise_giris" value="<?php echo $val['person_ise_giris'];?>"></td>
                </tr>
                <tr>
                    <td>
                        <div class="cool-green-label">SGK Giriş</div>
                    </td>
                    <td>
                    <input type="text" name="person_sgk_giris" class="form-control form-control-sm person_sgk_giris" value="<?php echo $val['person_sgk_giris']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-green-label">Çıkış Tarihi</div>
                    </td>
                    <td>
                    <input type="text" name="person_cikis" class="form-control form-control-sm person_cikis" value="<?php echo $val['person_cikis']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-green-label">Sigorta Türü</div>
                    </td>
                    <td>
                    <input type="text" name="person_sturu" class="form-control form-control-sm person_sturu" value="<?php echo $val['person_sturu']?>"></td>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="cool-green-label">SGK İşe Giriş Kodu</div>
                    </td>
                    <td>
                    <input type="text" name="person_giris_kod" class="form-control form-control-sm person_giris_kod" value="<?php echo $val['person_giris_kod']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-green-label">SGK İşe Giriş Adı</div>
                    </td>
                    <td>
                    <input type="text" name="person_giris_kod_ad" class="form-control form-control-sm person_giris_kod_ad" value="<?php echo $val['person_giris_kod_ad']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-grey-label">Görevi</div>
                    </td>
                    <td>
                    <input type="text" name="person_gorev" class="form-control form-control-sm person_gorev" value="<?php echo $val['person_gorev']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-grey-label">Maaş Bilgisi</div>
                    </td>
                    <td>
                    <input type="text" name="person_salary" class="form-control form-control-sm person_salary" value="<?php echo $val['person_salary']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-grey-label">Eğitim</div>
                    </td>
                    <td>
                    <input type="text" name="person_egitim" class="form-control form-control-sm person_egitim" value="<?php echo $val['person_egitim']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-grey-label">Adres</div>
                    </td>
                    <td>
                    <input type="text" name="person_adres" class="form-control form-control-sm person_adres" value="<?php echo $val['person_adres']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-grey-label">Telefon</div>
                    </td>
                    <td>
                    <input type="text" name="person_tel_gsm" class="form-control form-control-sm person_tel_gsm" value="<?php echo $val['person_tel_gsm']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-grey-label">GSM</div>
                    </td>
                    <td>
                    <input type="text" name="person_tel_cell" class="form-control form-control-sm person_tel_cell" value="<?php echo $val['person_tel_cell']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-blue-label">Banka</div>
                    </td>
                    <td>
                    <input type="text" name="person_banka" class="form-control form-control-sm person_banka" value="<?php echo $val['person_banka']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-blue-label">Banka Şube</div>
                    </td>
                    <td>
                    <input type="text" name="person_bank_sube" class="form-control form-control-sm person_bank_sube" value="<?php echo $val['person_bank_sube']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-blue-label">Banka Hesap</div>
                    </td>
                    <td>
                    <input type="text" name="person_bank_hesap" class="form-control form-control-sm person_bank_hesap" value="<?php echo $val['person_bank_hesap']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-blue-label">Banka IBAN</div>
                    </td>
                    <td>
                    <input type="text" name="person_bank_iban" class="form-control form-control-sm person_bank_iban" value="<?php echo $val['person_bank_iban']?>"></td>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="cool-red-label">Kıyafet Bilgileri</div>
                    </td>
                    <td>
                    <input type="text" name="person_kiyafet_detay" class="form-control form-control-sm person_kiyafet_detay" value="<?php echo $val['person_kiyafet_detay']?>"></td>
                    </td>
                </tr>

                </tbody>
            </table>
            <?php } ?>
        </div>
        </form>
        
        <div class="col-md-6" style="border:1px solid silver;padding: 12px 3px;">
            <table class="table table-sm table-right">
                <tr>
                    <td>
                        <div class="table-list data-area" 
                             data-url="<?php echo URL.'personel/find_elano/';?>"
                             data-path="<?php echo URL.'personel/remove_this_eleman'?>" 
                             data-permit="<?php echo URL.'personel/remove_this_permit'?>"
                             data-salary="<?php echo URL.'personel/remove_this_salary'?>"
                             data-theme="<?php echo PATH_THEME;?>">
                            <table class="table table-sm table-hover db-grid-table" data-perid="<?php echo $val['person_uuid']?>" data-detailID="0">
                                <thead>
                                    <th>No</th>
                                    <th>Adı</th>
                                    <th>Soyadı</th>
                                    <th>Giriş Tarihi</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    <?php $html='';
                                        foreach ($this->dbgrid as $val) {
                                            $html.='<tr><td class="p">'.$val['person_uuid'].'</td>';
                                            $html.='<td>'.$val['person_ad'].'</td><td>'.$val['person_soyad'].'</td>';
                                            $html.='<td>'.$val['person_ise_giris'].'</td>';
                                            $html.='<td><img src="'.PATH_THEME.'images/close_window_48px.png" class="remover remove-part" data-uid="'.$val['person_uuid'].'"/></td></tr>';
                                        } 
                                        echo $html;                                    
                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>        
        </div>
        
    </div>
</div>
<div class="clearfix mt-4"></div>

<?php require("modal-page.php"); ?>