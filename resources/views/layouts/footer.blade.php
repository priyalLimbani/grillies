<footer class="homefooter">
    <div class="testimonials">
      <h2><img src="/images/icons/testimonial.png"</h2>
      <div class="review-slide">
          <div class="review">
            <h3>Three visits so far: Yum! Yum! and Yum!</h3>
            <p>I have been to this restaurant three times now, and each time with different people. Everyone, including me, has enjoyed the delicious food. Everything is made fresh right on the...</p>
            <p>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <b>5/5</b>
            </p>
            <p>
              <span class="reviewer">- MexicoFanatic</span>
              <span class="reviewdate">from Toronto, Canada on 7 March 2016</span>
            </p>
            <a href="https://goo.gl/7aSl4T" target="_blank">
              <button type="button" class="btn btn-default">Read full review</button>
            </a>
          </div>

          <div class="review dispnone">
            <h3>Delicious, fresh &amp; fast</h3>
            <p>I live near this place and never even noticed it. It's a hidden gem! The menu offers lots of options, mostly in the range of mexican &amp; burgers. We ordered online and had it delivered...</p>
            <p>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star-empty goldentext"></span>
              <b>4/5</b>
            </p>
            <p>
              <span class="reviewer">- MarMadFred</span>
              <span class="reviewdate">from Toronto, Canada on 7 Jan 2016</span>
            </p>
            <a href="https://goo.gl/kbjdle" target="_blank">
              <button type="button" class="btn btn-default">Read full review</button>
            </a>
          </div>

          <div class="review dispnone">
            <h3>The Porker is awesome</h3>
            <p>I wanted Mexican so we checked out this place, as it wasn't too far from home. We each ordered a burrito - The Porker - a pulled pork burrito. I loved how many options...</p>
            <p>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star goldentext"></span>
              <span class="glyphicon glyphicon-star-empty goldentext"></span>
              <b>4/5</b>
            </p>
            <p>
              <span class="reviewer">- Megan M</span>
              <span class="reviewdate">from Toronto, Canada on 27 Jan 2014</span>
            </p>
            <a href="https://goo.gl/KrqBko" target="_blank">
              <button type="button" class="btn btn-default">Read full review</button>
            </a>
          </div>
      </div>
    </div>
    <div class="main-footer">
    <div class="container-fluid">
      <div class="main-container">
      <div class="col-lg-4 col-md-4 col-sm-3 about">
        <h3>About us</h3>
        <p>Looking for a quick bite or planning a get together, look no further, we have got you covered with delicious food like we have been doing for others for many years now.</p>
        <img class="footerlogo displaynonemobonly" src="/images/grillies-logo-red.png" alt="Grillies logo">
      </div>
      <div class="col-lg-4 col-md-4 col-sm-3 getintouch">
        <h3>Get in touch</h3>
        <table align="center">
         <?php $result= restaurantlocation();
              foreach ($result as $key => $value) {
               ?>
              <tr>
                <td class="verticaltop"><span class="glyphicon glyphicon-map-marker displaynonemobonly"></span></td>
                <td>{{ $value->shortname }} (<a href="tel:{{ $value->phone }}">{{ $value->phone }}</a>)</td>
              </tr>
             <?php  }  ?>
               
         <!--  <tr>
            <td class="verticaltop"><span class="glyphicon glyphicon-map-marker displaynonemobonly"></span></td>
            <td>2632, Danforth Avenue, Toronto, Ontario M4C 1L7, Canada <br />
              Phone: <a href="tel:6477481235">647-748-1235</a></td>
          </tr>
          <tr>
            <td class="verticaltop"><span class="glyphicon glyphicon-map-marker displaynonemobonly"></span></td>
            <td>1560, Bayview Avenue, Toronto, Ontario M4G 3B8, Canada <br>
              Phone: <a href="tel:6477481236">647-748-1236</a></td>
          </tr>
          <tr>
            <td class="verticaltop"><span class="glyphicon glyphicon-map-marker displaynonemobonly"></span></td>
            <td>149, Dundas Street East, Toronto, Ontario, M6P 1W9, Canada<br>
              Phone: <a href="tel:4166031232">416-603-1232</a></td>
          </tr> -->
        </table>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-3 links">
        <h3>Links</h3>
        <li><a href="/">Home</a></li>
        <li><a href="/phoneorder">Our menu</a></li>
        <li><a href="/deals">Deals</a></li>
        <li><a href="/faq">FAQs</a></li>
        <li><a href="/feedback">Contact</a></li>
      </div>
      <div class="col-lg-2 col-md-2 col-sm-3 social">
        <h3>Follow us</h3>
        <div>
        <li><a target="_blank" href="https://www.facebook.com/GrilliesInc/"><img src="/images/social-icons/fb.png"  class="displaynonemobonly"> Facebook</a></li>
        <li><a target="_blank" href="javascript:void()"><img src="/images/social-icons/twitter.png"  class="displaynonemobonly"> Twitter</a></li>
        <li><a target="_blank" href="https://www.instagram.com/grillies/"><img src="/images/social-icons/insta.png"  class="displaynonemobonly"> Instagram</a></li>
        <li><a target="_blank" href="https://www.tripadvisor.in/Restaurant_Review-g155019-d4602874-Reviews-Grillies-Toronto_Ontario.html"><img src="/images/social-icons/tripadvisor.png" class="displaynonemobonly"> Trip advisor</a></li>
      </div>
    </div>
    </div><!-- /.main-container-->
    </div><!-- /.container-fluid -->
    </div>
    <div class="copyright-footer">
      Copyright &copy; <?php echo date('Y'); ?> - Grillies. All rights reserved.
    </div>
</footer><!-- /.homefooter -->

<script type="text/javascript" src="/slick/slick.min.js"></script>
<script>
$('.review-slide').slick({autoplay: true, autoplaySpeed: 12000});
</script>
