<div class="site-index">
    <h4><?=$this->title;?></h4>
    <div class="body-content">
        <div class="row">
            <?= $this->render('_form', [
                'model' => $model,
                'backLink' => $backLink
            ]) ?>
        </div>
    </div>
</div>


