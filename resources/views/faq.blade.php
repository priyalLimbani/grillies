@extends('layouts.master')
@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>FAQ</h2>
@endsection

@section('maincontent')
<div class="main-container">
<span class="faq_heading"><h2>Faq's</h2></span>
<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
  <div class="panel panel-default">
    <div class="panel-heading faq" role="tab" id="headingOne">
      <h4 class="panel-title">
        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
          I have certain allergies and specific questions regarding your food and diet. What do I do?
        </a>
      </h4>
    </div>
    <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
      <div class="panel-body">
        If you have some questions regarding our food then you can write us by going on to our website https://www.grillies.ca and then press “Give us Feedback” tab on the top of the website. And if you are ordering online and want to tell us about your allergies then you can mention it in the special instructions section
        available on each ordering page.
      </div>
    </div>
  </div>
  <div class="panel panel-default">
    <div class="panel-heading" role="tab" id="faqheadingTwo">
      <h4 class="panel-title">
        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
          I am a vegetarian. What can I eat?
        </a>
      </h4>
    </div>
    <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
      <div class="panel-body">
        For vegetarian customers we have veggie Burger, Burrito, Salad and Rice bowls which we serve with our home made veggie patty (Made up of Potato, Beans and Corn). You can also have veggie tacos with fresh homemade beans and veggies as per your desire.
      </div>
    </div>
  </div>
  <div class="panel panel-default">
    <div class="panel-heading" role="tab" id="faqheadingThree">
      <h4 class="panel-title">
        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
          We don’t like spicy foods. Do you have a meat option which we can eat?
        </a>
      </h4>
    </div>
    <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
      <div class="panel-body">
        Actually, we have 3 kind of homemade grill sauce: Spicy, Medium and Sweet BBQ and it depends on you what kind of taste you would like. If you don’t like spicy then you can try our Sweet BBQ which is very mild or you can ask for Plain taste which means “no sauce”.
      </div>
    </div>
  </div>
<div class="panel panel-default">
  <div class="panel-heading" role="tab" id="faqheadingFour">
    <h4 class="panel-title">
      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
      When are you open?
      </a>
    </h4>
  </div>
  <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
    <div class="panel-body">
      The opening hours are: Mon-Wed: 11:00am-10:00pm, Thur: 11:00am-11:00pm, Fri-Sat: 11:00am-12:00am, Sun:11:00am-10:00pm
    </div>
  </div>
</div>
<div class="panel panel-default">
  <div class="panel-heading" role="tab" id="faqheadingFive">
    <h4 class="panel-title">
      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
      Where are you located?
      </a>
    </h4>
  </div>
  <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
    <div class="panel-body">
      We have 3 restaurant locations: Danforth Avenue, Bayview Avenue and Dundas Street. You can view full address by following this link. <a href="https://grillies.ca/feedback">https://grillies.ca/feedback</a>
    </div>
  </div>
</div>
<div class="panel panel-default">
  <div class="panel-heading" role="tab" id="faqheadingSix">
    <h4 class="panel-title">
      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
        Where do I find the prices for catering?
      </a>
    </h4>
  </div>
  <div id="collapseSix" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix">
    <div class="panel-body">
      For catering orders you can mail us on: <a href="grilliesinc@gmail.com">grilliesinc@gmail.com</a> or you can call us at on: +1 647-748-1235
    </div>
  </div>
</div>
<div class="panel panel-default">
  <div class="panel-heading" role="tab" id="faqheadingEiEight">
    <h4 class="panel-title">
      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseEiEight" aria-expanded="false" aria-controls="collapseEiEight">
        How do I order food by phone?
      </a>
    </h4>
  </div>
  <div id="collapseEiEight" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingEiEight">
    <div class="panel-body">
    To place your order on phone click here <a href="https://grillies.ca/phoneorder">https://grillies.ca/phoneorder</a>
    </div>
  </div>
</div>
<div class="panel panel-default">
  <div class="panel-heading" role="tab" id="faqheadingNine">
    <h4 class="panel-title">
      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
        I can't order online? What do I do?
      </a>
    </h4>
  </div>
  <div id="collapseNine" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingNine">
    <div class="panel-body">
        Simply call us on: <a href="tel:+1-6477481235">+1-6477481235</a> and we will guide you with the steps
    </div>
  </div>
</div>
  <div class="panel panel-default">
  <div class="panel-heading" role="tab" id="faqheadingTen">
    <h4 class="panel-title">
      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
        Where can I find coupons or promo code?
      </a>
    </h4>
  </div>
  <div id="collapseTen" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTen">
    <div class="panel-body">
        Simply visit the <a href="/deals">Deals</a> page to view latest offers and promo codes.
    </div>
  </div>
</div>
<div class="panel panel-default">
  <div class="panel-heading" role="tab" id="faqheadingEleven">
    <h4 class="panel-title">
      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
        Do you deliver and how far?
      </a>
    </h4>
  </div>
  <div id="collapseEleven" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingEleven">
    <div class="panel-body">
      Yes, we deliver to specific areas based on the postal codes. While placing the Online delivery order you will be asked postal code, you will only be able to place your order if you enter a postal code we deliver to, else, you will get an error message.
    </div>
  </div>
</div>
</div>
</div>
</div>
@endsection
