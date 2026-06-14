<?php
namespace backend\models\search;

use backend\models\db\Materials;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class MaterialsSearchModel extends Model
{
    public $id;
    public $name;
    public $percentage_of_carbon_monoxide;

    public function fields()
    {
        return [
            'name',
            'percentage_of_carbon_monoxide',
        ];
    }

    public function rules()
    {
        return [
            [[
                'name',
                'percentage_of_carbon_monoxide',
            ], 'safe'],
        ];
    }
    public function attributeLabels() : array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'percentage_of_carbon_monoxide' => 'Название',
        ];
    }

    public function search($params): ActiveDataProvider
    {

        $this->load($params);

        $query = Materials::find();

        $provider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 50,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
                'attributes' => [
                    'id',
                    'name',
                    'percentage_of_carbon_monoxide',
                ]
            ]
        ]);

        if(!$this->validate()){
            return $provider;
        }

        $query->andFilterWhere(['like', 'name', $this->name]);
        $query->andFilterWhere(['=', 'id', $this->id]);
        $query->andFilterWhere(['=', 'percentage_of_carbon_monoxide', $this->percentage_of_carbon_monoxide]);

        return $provider;

    }

}
