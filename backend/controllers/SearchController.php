<?php

namespace backend\controllers;

use backend\models\db\Details;
use backend\models\db\Materials;
use Yii;
use yii\filters\AccessControl;

class SearchController extends SiteController
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'editor'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionMaterial()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (empty($q = Yii::$app->request->post('q'))) {
            return ['results' => []];
        }

        $query = Materials::find()->select(['id', 'name as text']);

        if (is_numeric($q)) {
            $query->where(['id' => (int)$q]);
        } else {
            $query->where(['or', ['ilike', 'name', $q]]);
        }

        return ['results' => $query->asArray()->all()];
    }
    public function actionDetail()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (empty($q = Yii::$app->request->post('q'))) {
            return ['results' => []];
        }

        $query = Details::find()->select(['id', 'name as text']);

        if (is_numeric($q)) {
            $query->where(['id' => (int)$q]);
        } else {
            $query->where(['or', ['ilike', 'name', $q]]);
        }

        return ['results' => $query->asArray()->all()];
    }

}