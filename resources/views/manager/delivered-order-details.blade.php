@extends('layouts.manager.master')

@section('bannerclass')
<div class="order-banner internalbanner">
@endsection

@section('bannercontent')
<h2>View order</h2>
@endsection

@section('maincontent')


<div class="container-fluid super-container">
  <div class="main-container">

    <div class="confirm-order" id="confirm-order">

      <div class="thumbnail addressthumb nopadding">

          <div class="addressdetails">

            Order#: GR1658
            <button class="btn btn-primary pull-right"><span class="glyphicon glyphicon-print"></span> Resend for print</button>
            <br>
            <span class="label label-success">Delivered</span>
            <br><br>
            Pick-up from Bayview Avenue: 11:45AM<br><br>
            <div class="greytext pull-right righttext">
              <span class="label label-default">Bayview</span><br>
              Payment mode: Cash on Delivery<br>
              Timestamp: Wed, May 20, 2017 5:47 PM
            </div>

              <b>John Doe</b><br>

              <b>Mobile:</b> +1-6477481235<br>
              <b>Email:</b> johndoe@gmail.com

          </div>

        </div>

        <table class="table table-hover table-responsive table-bordered confirm-order-table">
          <tr>
            <th>S.No.</th>
            <th>Item</th>
            <th>Quantity</th>
            <th class="pricecolumn" colspan="2">Price</th>
          </tr>

          <tr>
            <td>1</td>
            <td class="lefttext">
              <b>Bouncy Fish Burger</b>
              <p class="descriptionpara">
                <span class="greytext">Label:</span> Rachael<br>
                <span class="greytext">Bread:</span> Sesame Bread<br>
                <span class="greytext">Grill sauce:</span> No grill sauce<br>
                <span class="greytext">Cheese:</span> Mozarella, Extra cheese ($1 extra)<br>
                <span class="greytext">Veggies:</span> Black olive, Cucumber, Grilled veggies<br>
                <span class="greytext">Sauce:</span> Secret Sauce, Ketchup, Italian, Ceasar<br>
                <span class="greytext">Combo:</span> Sprite can + Onion rings ($3.99 extra)<br>

              </p>
            </td>
            <td>2</td>
            <td colspan="2">
              $7.99
            </td>
          </tr>


          <tr>
            <td>2</td>
            <td class="lefttext">
              <b>Chicken Taco</b>
              <p class="descriptionpara">
                <span class="greytext">Bread:</span> Sesame Bread<br>
                <span class="greytext">Grill sauce:</span> No grill sauce<br>
                <span class="greytext">Cheese:</span> Mozarella<br>
                <span class="greytext">Veggies:</span> Black olive, Cucumber, Grilled veggies<br>
                <span class="greytext">Sauce:</span> Secret Sauce, Ketchup, Italian, Ceasar<br>
                <span class="greytext">Special instructions:</span> Make it extra spicy<br>

              </p>
            </td>
            <td>1</td>
            <td colspan="2">
              $10.50
            </td>
          </tr>


          <tr>
            <td></td>
            <td class="lefttext" colspan="2">
              Discount
            </td>
            <td class="norightborder" colspan="2">
              (-)$0
            </td>

          </tr>

          <tr>
            <td></td>
            <td class="lefttext" colspan="2">
              Tip
            </td>
            <td class="norightborder" colspan="2">
              $5
            </td>

          </tr>


          <tr>
            <td></td>
            <td class="lefttext" colspan="2">
              Sub Total
            </td>
            <td class="norightborder" colspan="2">
              $18.49
            </td>
          </tr>

          <tr>
            <td></td>
            <td class="lefttext" colspan="2">
              HST (13%)
            </td>
            <td class="norightborder" colspan="2">
              $2.40
            </td>
          </tr>

          <tr class="total">
            <td></td>
            <td class="lefttext" colspan="2">
              Grand Total (Amount payable)
            </td>
            <td class="norightborder" colspan="2">
              $20.89
            </td>
          </tr>

        </table>
      </div>
    </div>
<div>

@endsection
