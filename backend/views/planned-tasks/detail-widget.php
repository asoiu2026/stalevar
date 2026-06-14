<li class="list-group-item">

    <div class="row">
        <div class="col-10">
            <?=$detail['name'];?>
        </div>
        <div class="col-2">
            <a href="#" class="text-danger float-end" onclick="removeDetail(this, <?=$detail['id'];?>); return false;">Удалить</a>
        </div>
    </div>
    <input type="hidden" name="details[]" value="<?=$detail['id'];?>" />

</li>