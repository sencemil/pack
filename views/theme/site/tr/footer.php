<?php $siteInfo = $this->siteInfo ?? []; ?>
<footer id="footer" class="footer dark-background">

<div class="container footer-top">
  <div class="row gy-4">
    <div class="col-lg-5 col-md-12 footer-about">
      <a href="<?php echo URL?>" class="logo d-flex align-items-center">
        <img src="<?php echo SITE_THEME?>assets/img/logo-footer.png"/>
      </a>
      <ul style="list-style: none; padding: 0;">
        <li><?php echo $siteInfo['adres'] ?></li>
        <li><?php echo $siteInfo['def_ilce'].' / '.$siteInfo['def_il'] ?></li>
      </ul>
      <div class="social-links d-flex mt-4">
        <a href=""><i class="bi bi-twitter-x"></i></a>
        <a href=""><i class="bi bi-facebook"></i></a>
        <a href=""><i class="bi bi-instagram"></i></a>
        <a href=""><i class="bi bi-linkedin"></i></a>
      </div>
    </div>

    <div class="col-lg-2 col-6 footer-links">
      <h4>Bağlantılar</h4>
      <ul>
        <li><a href="#">ANASAYFA</a></li>
        <li><a href="#">KURUMSAL</a></li>
        <li><a href="#">MAĞAZA</a></li>
        <li><a href="#">İLETİŞİM</a></li>
        <li><a href="#">KVKK</a></li>
      </ul>
    </div>

    <div class="col-lg-2 col-6 footer-links">
      <h4>Kategoriler</h4>
      <ul>
        <li><a href="#">Mağaza Ambalajları</a></li>
        <li><a href="#">Gıda Ambalajları</a></li>
        <li><a href="#">Tekstil ve Temizlik Ambalajları</a></li>
        <li><a href="#">Endüstriyel Ambalajlar</a></li>
      </ul>
    </div>

    <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
      <h4>İLETİŞİM</h4>
      <p>Mimar Sinan Mah.  </p>
      <p>Selim Dede Cad. Kaya Sok.</p>
      <p>No:11 Çekmeköy/İstanbul</p>
      <p class="mt-4"><strong>Telefon:</strong> <span>+9 5589 55488 55</span></p>
      <p><strong>E-Posta:</strong> <span>info@ebrulipack.com</span></p>
    </div>

  </div>
</div>

<div class="container copyright text-center mt-4">
  <p>© <span>Copyright</span> <strong class="px-1 sitename">Ebruli Pack</strong> <span>All Rights Reserved</span></p>
  <div class="credits">
    Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
  </div>
</div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="<?php echo SITE_THEME?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo SITE_THEME?>assets/vendor/php-email-form/validate.js"></script>
<script src="<?php echo SITE_THEME?>assets/vendor/aos/aos.js"></script>
<script src="<?php echo SITE_THEME?>assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="<?php echo SITE_THEME?>assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="<?php echo SITE_THEME?>assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="<?php echo SITE_THEME?>assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

<!-- Main JS File -->
<script src="<?php echo SITE_THEME?>assets/js/main.js"></script>

</body>

</html>