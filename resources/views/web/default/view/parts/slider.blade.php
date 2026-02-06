<style>
    .carousel-inner > .item > img,
.carousel-inner > .item > a > img {
    width: 100%;
    margin: auto;
}
.container {width: 980px !important;}
</style>

<div class="container-fluid">
  <br>
  <div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    {{-- <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
      <li data-target="#myCarousel" data-slide-to="2"></li>
      <li data-target="#myCarousel" data-slide-to="3"></li>
    </ol> --}}

    <!-- Wrapper for slides -->
    <div class="carousel-inner" role="listbox">

      <div class="item active">
        <img src="https://alkite.files.wordpress.com/2009/05/surfing-1.jpg" alt="Chania" width="460" height="345">
        <div class="carousel-caption">
          <h3>Chania</h3>
          <p>The atmosphere in Chania has a touch of Florence and Venice.</p>
        </div>
      </div>

      <div class="item">
        <img src="https://softfix.in/front/website-assets-22/images/about/abou_img.jpg" alt="Chania" width="460" height="345">
        <div class="carousel-caption">
          <h3>Chania1</h3>
          <p>The atmosphere in Chania has a touch of Florence and Venice.</p>
        </div>
      </div>
    
      <div class="item">
        <img src="https://alkite.files.wordpress.com/2009/05/surfing-1.jpg" alt="Flower" width="460" height="345">
        <div class="carousel-caption">
          <h3>Flowers</h3>
          <p>Beatiful flowers in Kolymbari, Crete.</p>
        </div>
      </div>

      <div class="item">
        <img src="https://alkite.files.wordpress.com/2009/05/surfing-1.jpg" alt="Flower" width="460" height="345">
        <div class="carousel-caption">
          <h3>Flowers1</h3>
          <p>Beatiful flowers in Kolymbari, Crete.</p>
        </div>
      </div>
  
    </div>

    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>

  
</body>



{{-- <div class="container-fluid">
    <div class="row">
        
        <!-- background:url('{{ url('/') }}{{ get_option('main_page_slide','assets/default/images/view/sample/slider-sample.png') }}'); -->
        <div class="parts-slider" style="background: url(https://softfix.in/tesolshop/bin/admin/files/sliderr.png);">
            <div class="col-xs-12 col-md-4 col-md-offset-6 parts-slider-container">
                <h2>{{ get_option('main_page_slide_title','') }}</h2>
                <span>{{ get_option('main_page_slide_text','') }}</span>
                <div class="parts-slider-button">
                    <a href="{{ url('/') }}{!! get_option('main_page_slide_btn_1_url','/')  !!}">{{ get_option('main_page_slide_btn_1_text','') }}</a>
                    <a href="{{ url('/') }}{!! get_option('main_page_slide_btn_2_url','/')  !!}">{{ get_option('main_page_slide_btn_2_text','') }}</a>
                </div>
            </div>
            <i class="fa fa-angle-down down-flesh"></i>
        </div>
    </div>
</div> --}}
