<?php

namespace backend\models\forms;

use common\models\User;
use yii\base\Model;

class UserForm extends User
{

    public $role;
    public $password;
    public $image_upload;

    const SCENARIO_CREATE = 'create';
    const SCENARIO_UPDATE = 'update';

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['id','email', 'password', 'username', 'role'], 'safe'],
            [['email', 'username'], 'required', 'message' => 'Поле "{attribute}" нужно заполнить'],
            [['password'], 'required', 'message' => 'Поле "{attribute}" нужно заполнить', 'on' => self::SCENARIO_CREATE],
            ['email', 'email', 'message' => 'Формат электронной почты не верен'],
            ['username','unique','targetClass'=>'common\models\User', 'when' => [$this, 'whenSelfUnique'], 'message' => '{attribute} не уникален'],
            ['email','unique','targetClass'=>'common\models\User', 'when' => [$this, 'whenSelfUnique'], 'message' => '{attribute} не уникален'],
            [['image_upload'], 'file',  'extensions' => 'jpg'],
        ];
    }

    public function whenSelfUnique($model, $attribute) {

        return !User::find()
            ->where(['id' => (int) $model->id])
            ->andWhere([$attribute => $model->$attribute])
            ->exists();

    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_CREATE] = ['email', 'password', 'username', 'role', 'id'];
        $scenarios[self::SCENARIO_UPDATE] = ['email', 'password', 'username', 'role', 'id'];
        return $scenarios;
    }

    public function attributeLabels()
    {
        return [
            'password' => 'Пароль',
            'username' => 'Пользователь',
            'email' => 'E-mail',
            'role' => 'Роль',
            'image_upload' => 'Фотография',
        ];
    }

    public function upload()
    {
        if ($this->validate()) {
            $file = $this->image_upload;

            if (!$file) return false;

            $file_name = md5(time().$file->baseName) . '.' . $file->extension;
            $file_dir = \Yii::getAlias('@app').'/web/uploads/images/';
            $this->image_upload->saveAs($file_dir.$file_name);

            $imageParameters = getimagesize($file_dir.$file_name);

            if (isset($imageParameters['mime'])) {

                if ($imageParameters['mime'] == 'image/jpeg') {
                    $image = imagecreatefromjpeg($file_dir.$file_name);
                    imagejpeg($image,$file_dir.$file_name,95);
                } else {
                    unlink($file_dir.$file_name);
                    return false;
                }

            } else {
                return false;
            }

            return $file_name;
        } else {
            return false;
        }
    }

    public function modelName(): string
    {
        return $this->username;
    }

}