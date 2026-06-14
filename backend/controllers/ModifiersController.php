<?php

namespace backend\controllers;

use backend\models\db\ChemicalElements;
use backend\models\db\ChemicalElementsToModifier;
use backend\models\db\Logs;
use backend\models\db\Modifiers;
use backend\models\search\ModifiersSearchModel;
use PhpParser\Node\Expr\BinaryOp\Mod;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;


class ModifiersController extends SiteController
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
            "#" => 'Модификаторы'
        ];

        $searchModel = new ModifiersSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {

        $this->view->params['breadcrumbs'] = [
            "/modifiers" => 'Модификаторы',
            "#" => 'Создание модификатора'
        ];

        $model = new Modifiers();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            $materials = Yii::$app->request->post('Modifiers')['materials'];
            Modifiers::create($model, $materials);

            Logs::write($model, Logs::ACTION_MODIFIER_CREATE);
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
            "/modifiers" => 'Модификаторы',
            "#" => 'Редактирование модификатора'
        ];

        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            $materials = Yii::$app->request->post('Modifiers')['materials'];
            Modifiers::create($model, $materials);

            Logs::write($model, Logs::ACTION_MODIFIER_UPDATE);
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'chemicalElementsToMaterial' => Modifiers::getChemicalElements($id),
            'chemicalElements' => ChemicalElements::find()->all(),
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        Logs::write($model, Logs::ACTION_MODIFIER_DELETE);
        return $this->redirect(['index']);
    }

    protected function findModel($id): Modifiers
    {
        if (($model = Modifiers::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('common', 'The requested resource does not exist.'));
    }



}