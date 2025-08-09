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

  <link href="<?php echo SITE_THEME?>assets/css/main.css" rel="stylesheet">

 <!-- Schema.org Organization -->
  <script type="application/ld+json">
  {
    "@context":"https://schema.org",
    "@type":"Organization",
    "name":"[Firma Adı]",
    "url":"http://ebrulipack.com/",
    "logo":"http:/ebrulipack.com/views/theme/site/assets/img/logo.png",
    "sameAs": [],
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "[Adres Satırı]",
      "addressLocality": "[İlçe]",
      "addressRegion": "[İl]",
      "postalCode": "[Posta Kodu]",
      "addressCountry": "TR"
    },
    "contactPoint": [{
      "@type": "ContactPoint",
      "telephone": "+90 XXX XXX XX XX",
      "contactType": "customer service",
      "areaServed": "TR",
      "availableLanguage": ["tr","en"]
    }]
  }
  </script>

  <!-- FAQPage (isteğe bağlı; SEO için iyi) -->
  <script type="application/ld+json">
  {
    "@context":"https://schema.org",
    "@type":"FAQPage",
    "mainEntity":[
      {
        "@type":"Question",
        "name":"Hangi sektörlere ambalaj üretiyorsunuz?",
        "acceptedAnswer":{"@type":"Answer","text":"Gıda, tekstil, e-ticaret, kozmetik ve perakende başta olmak üzere birçok sektör için özel ambalaj, poşet ve karton kutu çözümleri üretiyoruz."}
      },
      {
        "@type":"Question",
        "name":"Baskılı poşetlerde minimum sipariş adedi nedir?",
        "acceptedAnswer":{"@type":"Answer","text":"Talep edilen ebat ve malzemeye göre MOQ değişir. Standart baskılı poşetlerde tipik olarak 3.000–5.000 adet aralığından başlar."}
      },
      {
        "@type":"Question",
        "name":"Teslim süresi ne kadar?",
        "acceptedAnswer":{"@type":"Answer","text":"Onay sonrası üretim yoğunluğuna bağlı olarak ortalama 7–15 iş günü içinde sevkiyat yapıyoruz."}
      }
    ]
  }
  </script>
</head>

<body class="index-page">
<?php $siteInfo = $this->siteInfo ?? [];?>
<header id="header" class="header sticky-top">

<div class="topbar d-flex align-items-center accent-background">
  <div class="container d-flex justify-content-center justify-content-md-between">
    <div class="contact-info d-flex align-items-center">
      <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:<?php echo $siteInfo['eposta']?>"><?php echo $siteInfo['eposta'] ?? 'Varsayılan E-posta adresi tanımlanmamış.'; ?></a></i>
      <i class="bi bi-phone d-flex align-items-center ms-4"><span><?php echo $siteInfo['tel'] ?? 'Varsayılan telefon numarası tanımlanmamış.'; ?></span></i>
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
            <?php $categoryBase = URL . $this->url . '/';// örn URL.'urunler/' ?>
            <ul>
              <?php foreach($this->category as $cat): ?>
                <li class="dropdown">
                  <a href="<?php echo $categoryBase . $cat['catLink']; ?>">
                    <span><?php echo $cat['ad']; ?></span>
                    <?php if(!empty($cat['subCategories'])): ?>
                      <i class="bi bi-chevron-down toggle-dropdown"></i>
                    <?php endif; ?>
                  </a>
                  <?php if(!empty($cat['subCategories'])): ?>
                  <ul>
                    <?php foreach($cat['subCategories'] as $sub): ?>
                      <li><a href="<?php echo $categoryBase . $cat['catLink'].'/'.$sub['catLink']; ?>"><?php echo $sub['ad']; ?></a></li>
                    <?php endforeach; ?>
                  </ul>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>

          </li>
          <?php else:?>
            <li><a href="<?php echo URL.$val['slug']?>" <?php echo($this->url==$val['slug'])? 'class="active"':''?>><?php echo mb_strtoupper($val['title'],'UTF-8')?></a></li>
          <?php endif;?>  
        <?php endforeach;?>
        <?php endif;?>
        <li><a href="<?php echo URL.'en'?>"><img src="<?php echo SITE_THEME?>assets/img/en-flag.png"/>&nbsp;English</a></li>
        <li><a href="<?php echo URL.'de'?>"><img src="<?php echo SITE_THEME?>assets/img/de-flag.png"/>&nbsp;Deutsch</a></li>        
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

  </div>

</div>

</header>
