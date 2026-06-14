<?php

namespace backend\controllers;

use backend\models\db\ChemicalElements;
use backend\models\db\ChemicalElementsToMaterial;
use backend\models\db\Logs;
use backend\models\db\Materials;
use backend\models\search\MaterialsSearchModel;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;


class MaterialsController extends SiteController
{

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'editor'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'editor', 'delete'],
                        'roles' => ['admin', 'technologist'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {

        $this->view->params['breadcrumbs'] = [
            "#" => 'Материалы'
        ];

        $searchModel = new MaterialsSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        $this->view->params['breadcrumbs'] = [
            "/materials" => 'Материалы',
            "#" => 'Создание материала'
        ];

        $model = new Materials();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Logs::write($model, Logs::ACTION_MATERIAL_CREATE);
            return $this->redirect(['index']);

        }


        return $this->render('create', [
            'model' => $model,
            'chemicalElementsToMaterial' => [],
            'chemicalElements' => ChemicalElements::find()->all(),
        ]);
    }

    public function actionUpdate($id)
    {

        $this->view->params['breadcrumbs'] = [
            "/materials" => 'Материалы',
            "#" => 'Редактирование материала'
        ];

        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Logs::write($model, Logs::ACTION_MATERIAL_UPDATE);
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'chemicalElementsToMaterial' => Materials::getChemicalElements($id),
            'chemicalElements' => ChemicalElements::find()->all(),
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        Logs::write($model, Logs::ACTION_MATERIAL_DELETE);
        return $this->redirect(['index']);
    }

    protected function findModel($id): Materials
    {
        if (($model = Materials::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('common', 'The requested resource does not exist.'));
    }


}