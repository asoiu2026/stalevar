<?php

namespace backend\models\db;

use backend\models\BaseModel;
use Yii;
use yii\helpers\ArrayHelper;

class Modifiers extends BaseModel
{

    public $materials;
    public static function tableName(): string
    {
        return 'modifiers';
    }

    public function fields(): array
    {
        return [
            'id',
            'name'
        ];
    }

    public function rules(): array
    {
        return [
            [['name', 'materials'], 'required'],
            [['id'], 'integer'],
            [['name',], 'string', 'max' => 255],
            ['materials', 'safe']
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'materials' => 'Материалы',
        ];
    }


    public function getTable(): array
    {

        $chemicalElementsToMaterial = ChemicalElementsToModifier::find()
            ->with('element')
            ->where(['modifier_id' => $this->id])
            ->all();

        $data = [];

        $chemicalElements = ArrayHelper::map(
            ChemicalElements::find()->asArray()->all(),
            'id', 'name');

        foreach ($chemicalElementsToMaterial as $chemicalElement) {
            $data[$chemicalElements[$chemicalElement->element_id]] = [
                'min' => $chemicalElement->min,
                'max' => $chemicalElement->max,
            ];
        }

        return $data;

    }

    public function afterSave($insert, $changedAttributes): bool
    {

        foreach (Yii::$app->request->post('min') as $element_id => $value) {


            if (empty(Yii::$app->request->post('max')[$element_id])) {
                $max = null;
            } else {
                $max = floatval(Yii::$app->request->post('max')[$element_id]);
            }
            if (empty(Yii::$app->request->post('min')[$element_id])) {
                $min = null;
            } else {
                $min = floatval(Yii::$app->request->post('min')[$element_id]);
            }


            if ($max != null and $min != null) {
                if ($min > $max) {
                    $min = $max;
                }
            }

            if ($max != null and $min == null) {
                $min = 0;
            }

            $loss = floatval(Yii::$app->request->post('loss')[$element_id]);

            $chemicalElementsToMaterialItem = ChemicalElementsToModifier::find()->where(['modifier_id' => $this->id, 'element_id' => $element_id])->one();
            if ($chemicalElementsToMaterialItem) {
                $chemicalElementsToMaterialItem->min = $min;
                $chemicalElementsToMaterialItem->max = $max;
                $chemicalElementsToMaterialItem->loss = $loss;
                $chemicalElementsToMaterialItem->save();
            } else {
                $chemicalElementsToMaterialItem = new ChemicalElementsToModifier();
                $chemicalElementsToMaterialItem->modifier_id = $this->id;
                $chemicalElementsToMaterialItem->element_id = $element_id;
                $chemicalElementsToMaterialItem->min = $min;
                $chemicalElementsToMaterialItem->max = $max;
                $chemicalElementsToMaterialItem->loss = $loss;
                $chemicalElementsToMaterialItem->save();
            }

        }

        return true;
    }

    public static function getChemicalElements($id): array
    {

        $chemicalElementsToMaterial = ChemicalElementsToModifier::find()
            ->with('element')
            ->where(['modifier_id' => $id])
            ->all();

        $data = [];

        foreach ($chemicalElementsToMaterial as $chemicalElement) {
            $data[$chemicalElement->element_id] = [
                'min' => $chemicalElement->min,
                'max' => $chemicalElement->max,
                'loss' => $chemicalElement->loss,
            ];
        }

        return $data;
    }

    public function modelName(): string
    {
        return  $this->name;
    }

    public static function create($model, $materials)
    {
        // Yii::$app->request->post('Modifiers')['material_id']

        ModifierMaterial::deleteAll(['modifier_id' => $model->id]);

        foreach ($materials as $material) {
            $modelModifierMaterial = new ModifierMaterial();
            $modelModifierMaterial->modifier_id = $model->id;
            $modelModifierMaterial->material_id = $material;
            $modelModifierMaterial->save();
        }
    }
}
