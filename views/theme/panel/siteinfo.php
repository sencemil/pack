<?php
  if ($this->data!==null) {
    $value=$this->data;
  }
?>
<div class="container">
<form method="post" action="<?php echo URL;?>admin/siteinfo/save_site_info" id="siteForm" name="siteinfo-form" novalidate>
  <div class="row mb-2">
    <div class="col-md-12 border rounded mt-2">
      <button type="submit" class="btn-style">Ayarları Kaydet</button>    
    </div>
  </div>
  <div class="row">
  <div class="accordion mt-2" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
        Şirket Bilgileri
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="mb-3 mt-3">
        <label>
          Logonuz(Site başlığında yer alıcaktır.)
        </label>
            <div class="input-group">
                <input type="text" name="site_head_logo" class="form-control site_logo" placeholder="Fotoğraf Seçiniz" value="<?php echo isset($value['site_head_logo'])? $value['site_head_logo']:''?>" aria-label="" aria-describedby="basic-addon1" tabindex="1" required>
                <span class="input-group-text">
                    <button class="btn btn-outline-secondary " type="button" id="fotografSecBtn"><i class="bi bi-upload"></i></button>
                </span>
            </div>
        </div>
        
        <div class="mb-3 mt-3">
          <label>
            Ad : (Site başlıklarında ve Copyright kısmında görüntülenen isim belirlenir.)
          </label>
          <input class="form-control" type="text" name="def_ad" value="<?php echo isset($value['def_ad'])? $value['def_ad']:''; ?>"/>
        </div>

        <div class="mb-3 mt-3">
          <label>
            Açık Adresiniz:
          </label>
          <input class="form-control" type="text" name="adres" value="<?php echo isset($value['adres'])? $value['adres']:''; ?>"/>
        </div>

        <div class="mb-3 mt-3">
          <label>
          İl :
          </label>
          <input class="form-control" type="text" name="def_il" value="<?php echo isset($value['def_il'])? $value['def_il']:''; ?>"/>
        </div>

        <div class="mb-3 mt-3">
          <label>
            İlçe :
          </label>
          <input class="form-control" type="text" name="def_ilce" value="<?php echo isset($value['def_ilce'])? $value['def_ilce']:''; ?>"/>
        </div>

        <div class="mb-3 mt-3">
        <label>
          Vergi Dairesi:
        </label>
        <input class="form-control" type="text" name="vergi_da" value="<?php echo isset($value['vergi_da'])? $value['vergi_da']:''; ?>"/>
        </div>

        <div class="mb-3 mt-3">
        <label>
          Vergi No :
        </label>
        <input class="form-control" type="text" name="vergi_no" value="<?php echo isset($value['vergi_no'])? $value['vergi_no']:''; ?>"/>
        </div>

      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
        İletişim Bilgileri
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="mb-3 mt-3">
          <label>
            E-posta : (Bu epostadan bildirim alabilmek için işaretleyin)
          </label>  
          <div class="input-group">
            <input type="text" class="form-control eposta" name="eposta" value="<?php echo isset($value['eposta'])? $value['eposta']:''; ?>" aria-label="Text input with checkbox">
              <div class="input-group-text">
                <input type="checkbox" name="e1_stt" class="e1_stt" <?= (isset($value['e1_stt'])? $value['e1_stt']:''==1)? 'checked="true"' : '' ;?> aria-label="Bildirim Al">
              </div>
          </div>
        </div>

        <div class="mb-3 mt-3">
          <label>
            E-posta : (Bu epostadan bildirim alabilmek için işaretleyin)
          </label>  
          <div class="input-group mb-3">
            <input type="text" class="form-control eposta2" name="eposta2" value="<?php echo isset($value['eposta2'])? $value['eposta2']:''; ?>" aria-label="Text input with checkbox">
              <div class="input-group-text">
                <input type="checkbox" name="e2_stt" class="e2_stt" <?= (isset($value['e2_stt'])? $value['e2_stt']:''==1)? 'checked="true"' : '' ;?> aria-label="Bildirim Al">
              </div>
          </div>
        </div>

        <div class="mb-3 mt-3">
          <label>
            E-posta : (Bu epostadan bildirim alabilmek için işaretleyin)
          </label>  
          <div class="input-group mb-3">
            <input type="text" class="form-control eposta3" name="eposta3" value="<?php echo isset($value['eposta3'])? $value['eposta3']:''; ?>" aria-label="Text input with checkbox">
            <div class="input-group-prepend">
              <div class="input-group-text">
                <input type="checkbox" name="e3_stt"  class="e3_stt" <?= (isset($value['e3_stt'])? $value['e3_stt']:''==1)? 'checked="true"' : '' ;?> aria-label="Bildirim Al">
              </div>
            </div>
          </div>
        </div>

        <div class="mb-3 mt-3">
          <label>
            E-posta : (Bu epostadan bildirim alabilmek için işaretleyin)
          </label>  
          <div class="input-group mb-3">
            <input type="text" class="form-control eposta4" name="eposta4" value="<?php echo isset($value['eposta4'])? $value['eposta4']:''; ?>" aria-label="Text input with checkbox">
            <div class="input-group-prepend">
              <div class="input-group-text">
                <input type="checkbox" name="e4_stt"  class="e4_stt" <?= (isset($value['e4_stt'])? $value['e4_stt']:''==1)? 'checked="true"' : '' ;?> aria-label="Bildirim Al">
              </div>
            </div>
          </div>
        </div>

        <div class="mb-3 mt-3">
        <label>
          İş Telefonu:
        </label>
        <input class="form-control" type="text" name="tel" value="<?php echo isset($value['tel'])? $value['tel']:''; ?>"/>
        </div>

        <div class="mb-3 mt-3">
        <label>
          Cep Telefonu:
        </label>
        <input class="form-control" type="text" name="gsm" value="<?php echo isset($value['gsm'])? $value['gsm']:''; ?>"/>
        </div>

        <div class="mb-3 mt-3">
        <label>
          Whatsapp Hattı(Lütfen başında sıfır olmadan giriniz)  :
        </label>
        <input class="form-control" type="text" name="whatsapp" value="<?php echo isset($value['whatsapp'])? $value['whatsapp']:''; ?>"/>
        </div>

        <div class="mb-3 mt-3">
        <label>
          Varsayılan Whatsapp Mesajı :
        </label>
        <input class="form-control" type="text" name="whatsapp_txt" value="<?php echo isset($value['whatsapp_txt'])? $value['whatsapp_txt']:''; ?>"/>
        <small id="WhatsappHelp" class="form-text text-danger">Ürünlerde otomatik ürün bilgisi girilecektir.</small>
        </div>

        <div class="mb-3 mt-3">
        <label>
          Faks No:
        </label>
        <input class="form-control" type="text" name="faks" value="<?php echo isset($value['faks'])? $value['faks']:''; ?>"/>
        </div>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        Sosyal Medya Bilgileri
      </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="mb-3 mt-3">
        <label>
          Facebook Linkiniz:
        </label>
        <input class="form-control" type="text" name="facelink" value="<?php echo isset($value['facelink'])? $value['facelink']:''; ?>"/>
        </div>

        <div class="mb-3 mt-3">
        <label>
          Instagram Linkiniz:
        </label>
        <input class="form-control" type="text" name="instalink" value="<?php echo isset($value['instalink'])? $value['instalink']:''; ?>"/>
        </div>

        <div class="mb-3 mt-3">
        <label>
          Tweet Linkiniz:
        </label>
        <input class="form-control" type="text" name="tweetlink" value="<?php echo isset($value['tweetlink'])? $value['tweetlink']:''; ?>"/>
        </div>
      </div>
    </div>
  </div>
</div>
</form>
</div>
<?php require('photos-modal.php')?>