<?php

namespace backend\models\db;

use backend\models\BaseModel;
use Yii;


class Materials extends BaseModel
{

    public $modifiers;
    public $details;
    public static function tableName(): string
    {
        return 'materials';
    }

    public function fields(): array
    {
        return [
            'id',
            'name',
            'percentage_of_carbon_monoxide',
            'measurement_technique'
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'percentage_of_carbon_monoxide' => '% Угара',
            'modifiers' => 'Модификаторы'
        ];
    }

    public function rules(): array
    {
        return [
            [['name', 'percentage_of_carbon_monoxide', 'modifiers', 'details'], 'required'],
            [['id'], 'integer'],
            ['name', 'string'],
            ['percentage_of_carbon_monoxide', 'double'],
            [['measurement_technique',], 'string', 'max' => 255],
            ['details', 'each', 'rule' => ['integer']],
            ['modifiers', 'each', 'rule' => ['integer']],
        ];
    }

    public function getElements()
    {
        return $this->hasMany(ChemicalElements::class, ['id' => 'element_id'])
            ->viaTable('chemical_elements_to_material', ['material_id' => 'id']);
    }

    public function afterSave($insert, $changedAttributes)
    {
        DetailsToMaterials::deleteAll(['material_id' => $this->id]);
        foreach ($this->details as $detail) {
            $model = new DetailsToMaterials();
            $model->detail_id = $detail;
            $model->material_id = $this->id;
            $model->save();
        }

        ModifierMaterial::deleteAll(['material_id' => $this->id]);
        foreach ($this->modifiers as $modifier) {
            $model = new ModifierMaterial();
            $model->modifier_id = $modifier;
            $model->material_id = $this->id;
            $model->save();
        }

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


            $chemicalElementsToMaterialItem = ChemicalElementsToMaterial::find()->where(['material_id' => $this->id, 'element_id' => $element_id])->one();
            if ($chemicalElementsToMaterialItem) {
                $chemicalElementsToMaterialItem->min = $min;
                $chemicalElementsToMaterialItem->max = $max;
                $chemicalElementsToMaterialItem->save();
            } else {
                $chemicalElementsToMaterialItem = new ChemicalElementsToMaterial();
                $chemicalElementsToMaterialItem->material_id = $this->id;
                $chemicalElementsToMaterialItem->element_id = $element_id;
                $chemicalElementsToMaterialItem->min = $min;
                $chemicalElementsToMaterialItem->max = $max;
                $chemicalElementsToMaterialItem->save();
            }

        }

        return true;
    }

    public static function getChemicalElements($id): array
    {
        $chemicalElementsToMaterial = ChemicalElementsToMaterial::find()
            ->with('element')
            ->where(['material_id' => $id])
            ->all();

        $data = [];

        foreach ($chemicalElementsToMaterial as $chemicalElement) {
            $data[$chemicalElement->element_id] = [
                'min' => $chemicalElement->min,
                'max' => $chemicalElement->max,
            ];
        }

        return $data;
    }

    public function modelName(): string
    {
        return $this->name;
    }



}
