<?php

if (ctype_digit($sample_id)) {
    $sample = $sample_id;
} else {
    $sample = json_encode($sample_id);
}

?>

<h5><?=$step+1;?>-й модификатор</h5>

<ul class="ps-0">
<?php foreach ($modifiers as $modifier) { ?>
    <li class="list-group-item p-1 col-3 block-nowrap float-start" data-id="<?=$modifier['id'];?>">
        <a id="modifier-<?=$step;?>-<?=$modifier['id'];?>" href="#" class="w-100 btn btn-primary btn-lg"
           onclick='apply_modifier(<?=$modifier['id'];?>, <?=$step?>, <?=$chemical_element_id;?>, <?=$sample?>, <?=$mass;?>, this); return false;'> <?=$modifier['name'];?> </a>
    </li>
<?php } ?>
</ul>