<?php

/** @var yii\web\View $this */
use common\models\User;
$this->title = 'Реестр пользователей';
?>
<div class="site-index">

    <div class="body-content">

        <div class="row">

            <h1><?=$this->title;?></h1>

            <?=\yii\helpers\Html::a('Добавить пользователя', '/users/editor', ['class' => 'btn btn-success btn-lg btn-block w-100 mb-2 ']); ?>

            <div class="table-responsive">

            <?
                $authManager = Yii::$app->authManager;
                $roles = User::getSystemRoles();
            ?>

            <? echo \yii\grid\GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'pager' => [
                    'class' => 'yii\bootstrap5\LinkPager'
                ],
                'columns' => [
                    [
                        'attribute' => 'id',
                        'label' => 'ID',
                        'contentOptions' => ['style' => 'width:50px;'],
                    ],
                    [
                        'attribute' => 'username',
                        'label' => 'Имя пользователя',
                    ],
                    [
                        'attribute' => 'role',
                        'label' => 'Роль',
                        'content' => function($model) use ($authManager) {
                            $badges = '';
                            foreach ($authManager->getRolesByUser($model->id) as $role) {
                                $badges .= '<span class="label label-primary">'.$role->description.'</span>';
                            }
                            return $badges;
                        },
                        'filter' => $roles,
                    ],
                    [
                        'header' => 'Управление пользователями',
                        'contentOptions' => ['style' => 'width:100px;'],
                        'content' => function($model) {

                            $controls = \yii\helpers\Html::a('Редактировать', '/users/editor/'.$model['id'],
                                [
                                    'class'   => 'btn btn-success btn-block me-1 w-100 mb-2'
                                ]);

                            $controls .= \yii\helpers\Html::a('Удалить', '/users/delete/'.$model['id'],
                                [
                                    'class' => 'btn btn-danger btn-block w-100' ,
                                    'onclick' => 'confirmation(event); return false;'
                                ]);

                            return $controls;



                        }
                    ],
                ],
                'layout' => "{items}\n{pager}\n{summary}",
                'summary'=>'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
            ]); ?>
            </div>

        </div>
    </div>
</div>

