<?php
namespace backend\models\search;

use backend\models\db\Flasks;
use backend\models\db\Materials;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class FlasksSearchModel extends Model
{
    public $id;
    public $name;
    public $status;

    public function fields()
    {
        return [
            'name',
            'status',
        ];
    }

    public function rules()
    {
        return [
            [[
                'name',
                'status',
            ], 'safe'],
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

        $query = Flasks::find();

        $provider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 50,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_ASC],
                'attributes' => [
                    'id',
                ]
            ]
        ]);

        if(!$this->validate()){
            return $provider;
        }

        $query->andFilterWhere(['like', 'name', $this->name]);
        $query->andFilterWhere(['=', 'id', $this->id]);

        return $provider;

    }

}
