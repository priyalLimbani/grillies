<div class="modal fade offeritemsmodal" id="selectedofferitems{{$alldeal->id}}" tabindex="-1" role="dialog" aria-labelledby="selectItemModal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header offeritemsmodalheader">
        Valid On
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

      </div>


<div class="modal-body offeritemsmodalbody label400">
  <?php
    $itemsname=checkedofferitem($alldeal->id);
    $items=explode(',',$itemsname);
  ?>
  <ul>
    @foreach($items as $item)
      <li>
        {{itemsName($item)}} ({{categoryName(categoryIds($item))}})
      </li>
    @endforeach
  </ul>

</div><!--modal body end -->

    <div class="modal-footer">
      <button type="button" class="btn btn-default offeritemsmodalclose" data-dismiss="modal">Close</button>
    </div>

  </div>
 </div>
</div>
