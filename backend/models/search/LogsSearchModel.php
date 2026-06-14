<?php

namespace backend\models\search;

use backend\models\db\Logs;
use common\models\User;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class LogsSearchModel extends Model
{
    public $id;
    public $model;
    public $model_id;
    public $action_id;
    public $user_id;
    public $datetime;

    public function fields()
    {
        return [
            'id',
            'model',
            'model_id',
            'action_id',
            'user_id',
            'datetime'
        ];
    }

    public function rules()
    {
        return [
            [[
                'id',
                'model',
                'model_id',
                'action_id',
                'user_id',
                'datetime'
            ], 'safe'
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [

        ];

    }


    public function search(array $params): ActiveDataProvider
    {
        $this->load($params);

        $query = Logs::find();

        $provider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 100,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
                'attributes' => [
                    'id',
                    'datetime',
                ]
            ]
        ]);

        if (!$this->validate()) {
            return $provider;
        }

        /*
        if (($this->role)) {
            $query->join('LEFT JOIN','auth_assignment','auth_assignment.user_id = id::varchar(255)')
                ->where(['auth_assignment.item_name' => $this->role]);
        }

        $query->andFilterWhere(['like', 'username', $this->username]);
        */

        $query->andFilterWhere(['=', 'user_id', $this->user_id]);
        $query->andFilterWhere(['=', 'action_id', $this->action_id]);
        $query->andFilterWhere(['=', 'model', $this->model]);

        return $provider;
    }
}
