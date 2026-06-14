<?php

namespace backend\models\db;

use backend\models\BaseModel;

class Details extends BaseModel
{
    public $materials;

    public static function tableName(): string
    {
        return 'details';
    }

    public function fields(): array
    {
        return [
            'id',
            'name',
            'number_details',
            'weight',
            'slot_flask'
        ];
    }

    public function rules(): array
    {
        return [
            [['name', 'number_details', 'weight', 'materials'], 'required'],
            [['id', 'number_details'], 'integer'],
            ['weight', 'number'],
            [['name',], 'string', 'max' => 255],
            ['materials' , 'each', 'rule' => ['integer']],
            ['slot_flask', 'integer', 'min' => 1, 'max' => 2],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'number_details' => 'Число деталей',
            'weight' => 'Вес',
            'materials' => 'Материалы',
            'slot_flask' => 'Число кустов в опоке',
        ];
    }
    public function getElements()
    {
        return $this->hasMany(ChemicalElements::class, ['id' => 'element_id'])
            ->viaTable(ChemicalElementsToMaterial::tableName(), ['material_id' => 'id']);
    }

    public function modelName(): string
    {
        return $this->name;
    }
    public function afterSave($insert, $changedAttributes)
    {
        DetailsToMaterials::deleteAll(['detail_id' => $this->id]);
        foreach ($this->materials as $material) {
            $model = new DetailsToMaterials();
            $model->detail_id = $this->id;
            $model->material_id = $material;
            $model->save();
        }
    }
}
