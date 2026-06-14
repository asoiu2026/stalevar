<?php
$this->title = 'Редактирование планового задания'
?>
<div class="site-index">
    <div class="body-content">
        <div class="row">
            <?= $this->render('_form', [
                'model' => $model,
                'backLink' => $backLink,
            ]) ?>
        </div>
    </div>
</div>
