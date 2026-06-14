<?php
namespace backend\models\search;

use backend\models\db\Modifiers;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class ModifiersSearchModel extends Model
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
            [[
                'name',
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

        $query = Modifiers::find();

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
        $query->andFilterWhere(['=', 'id', $this->id]);

        return $provider;

    }

}
