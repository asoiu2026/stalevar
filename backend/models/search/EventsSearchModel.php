<?php
namespace backend\models\search;

use backend\models\db\Events;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class EventsSearchModel extends Model
{
    public $id;
    public $name;

    public function fields()
    {
        return [
            'name',
        ];
    }

    public function rules()
    {
        return [
           ['name', 'string', 'max' => 255],
        ];
    }
    public function attributeLabels() : array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
        ];
    }

    public function search($params): ActiveDataProvider
    {

        $this->load($params);

        $query = Events::find();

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
                ]
            ]
        ]);

        if(!$this->validate()){
            return $provider;
        }

        $query->andFilterWhere(['like', 'name', $this->name]);
        return $provider;

    }

}
