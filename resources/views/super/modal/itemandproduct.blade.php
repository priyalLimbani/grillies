<div class="modal fade offeritemsmodal" id="selectedfreecategoryModal{{$alloffer->id}}" tabindex="-1" role="dialog" aria-labelledby="selectItemModal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header offeritemsmodalheader">
        Selected Categories and products
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

      </div>

      <div class="modal-body offeritemsmodalbody label400">
        <br>

        <div class="selectedproandcat">
          <?php
              $itemsname=checkedofferitem($alloffer->id);
              $items=explode(',',$itemsname);
            ?>
            <ul>
              @foreach($items as $item)
                <li>
                  {{itemsName($item)}} ({{categoryName(categoryIds($item))}})
                </li>
              @endforeach
            </ul>
        </div>

       </div> <!--Modal body end-->

    <div class="modal-footer">

      <button type="button" class="btn btn-default offeritemsmodalclose" data-dismiss="modal">Close</button>

    </div>
  </div>
</div>
</div>
