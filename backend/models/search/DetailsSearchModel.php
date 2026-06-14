<?php
namespace backend\models\search;

use backend\models\db\Details;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class DetailsSearchModel extends Model
{
    public $id;
    public $name;
    public $number_details;
    public $weight;

    public function fields()
    {
        return [
            'name',
            'number_details',
            'weight',
        ];
    }

    public function rules()
    {
        return [
            [[
                'name',
                'number_details',
                'weight',
            ], 'safe'],
        ];
    }
    public function attributeLabels() : array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'number_details' => 'Число деталей',
            'weight' => 'Вес',
        ];
    }

    public function search($params): ActiveDataProvider
    {

        $this->load($params);

        $query = Details::find();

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
                    'number_details',
                    'weight',
                ]
            ]
        ]);

        if(!$this->validate()){
            return $provider;
        }

        $query->andFilterWhere(['like', 'name', $this->name]);
        $query->andFilterWhere(['=', 'number_details', $this->number_details]);
        $query->andFilterWhere(['=', 'weight', $this->weight]);


        //$query->andFilterWhere(['like', 'name', $this->name]);
        //$query->andFilterWhere(['=', 'id', $this->id]);
        //$query->andFilterWhere(['=', 'percentage_of_carbon_monoxide', $this->percentage_of_carbon_monoxide]);

        return $provider;

    }

}
