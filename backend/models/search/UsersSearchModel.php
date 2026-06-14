<?php
namespace backend\models\search;

use common\models\User;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class UsersSearchModel extends Model
{
    public $id;
    public $username;
    public $email;
    public $role;
    public $assignments;
    public function fields()
    {
        return [
            'username',
            'email',
            'role',
            'assignments',
        ];
    }

    public function rules()
    {
        return [
            [[
                'username',
                'email',
                'role',
                'assignments',
            ], 'safe'],
        ];
    }
    public function attributeLabels() : array
    {
        return [

        ];
    }

    public function getAssignments()
    {
        return \Yii::$app->authManager->getRolesByUser($this->id);

    }

    public function search(array $params): ActiveDataProvider
    {
        $this->load($params);

        $query = User::find()->where(['status' => 10]);

        $provider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
                'attributes' => [
                    'id',
                    'username',
                ]
            ]
        ]);

        if(!$this->validate()){
            return $provider;
        }

        if (($this->role)) {
            $query->join('LEFT JOIN','auth_assignment','auth_assignment.user_id = id::varchar(255)')
                ->andWhere(['auth_assignment.item_name' => $this->role]);
        }

        $query->andFilterWhere(['like', 'username', $this->username]);

        return $provider;
    }
}
