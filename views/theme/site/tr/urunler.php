<?php  
  $title=$this->pageContent['pageInfo']['title'];
  $product=$this->pageContent['productInfo'];
  ?>
<div class="page-title-section">		
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="page-title"><h1><?php echo $title?></h1></div>
      </div>
    </div>
  </div>	
</div>
<div class="container mt-5 mb-5">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
          <?php if(isset($product) && $product!=null) {
            foreach($product as $val) {?>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
              <div class="portfolio-content h-100">
                <a href="<?php echo PATH_THEME.'images/uploads/'.$val['dosya_adi']?>" data-gallery="portfolio-gallery-app" class="glightbox"><img src="<?php echo PATH_THEME.'images/uploads/'.$val['dosya_adi']?>" class="img-fluid" alt=""></a>
                <div class="portfolio-info">
                  <h4><a href="portfolio-details.html" title="More Details"><!-- Başlık eklenebilir.--></a></h4>
                  <p><!-- Açıklama eklenebilir.--></p>
                </div>
              </div>
            </div><!-- End Portfolio Item -->
            <?php } }?>

          </div><!-- End Portfolio Container -->

        </div>

      </div>