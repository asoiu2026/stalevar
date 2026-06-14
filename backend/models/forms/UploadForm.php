<?php
namespace backend\models\forms;

use backend\models\db\ChemicalElements;
use backend\models\db\ChemicalElementsToSpectrometer;
use backend\models\db\Files;
use backend\models\db\Logs;
use backend\models\db\PlannedTask;
use backend\models\db\Samples;
use Faker\Core\File;
use Yii;
use yii\base\Model;
use yii\db\Exception;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class UploadForm extends Model
{
    /**
     * @var UploadedFile
     */
    public $xlsFile;
    public $task_id;

    public function rules()
    {
        return [
            [['xlsFile'], 'file', 'skipOnEmpty' => false, 'extensions' => 'xls'],
            ['task_id', 'integer'],
        ];
    }

    /**
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function upload(PlannedTask $task): bool
    {


        if ($this->validate()) {

            $nameFile = microtime(true) * 10000;

            if($this->xlsFile->saveAs('uploads/spectrometer/' . $nameFile . '.' . $this->xlsFile->extension)){

                $file = new Files();
                $file->name = (string) $nameFile;
                $file->type = Files::TYPE_EXCEL;
                $file->save();

                $stove_number = preg_replace('/[^0-9]/', '', $task->stoves->name);

                $fullName = Yii::getAlias('@backend').'/web/uploads/spectrometer/'.$nameFile.'.xls';

                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
                $spreadsheet = $reader->load($fullName);
                $sheet = $spreadsheet->getSheet($spreadsheet->getFirstSheetIndex());
                $data = $sheet->toArray();

                if(!isset($data[4])){
                    Yii::$app->session->setFlash('error', 'Данные в файле не корректные!');
                    return false;
                }
                if(!isset($data[5][0]) or !isset($data[5][1]) or !isset($data[5][3])){
                    Yii::$app->session->setFlash('error', 'Данные в файле не корректные!');
                    return false;
                }

                //номер печи – номер плавки – номер пробы
                $dataItem = explode('-', str_replace('"', '',$data[5][0]));
                if(!isset($dataItem[1])){
                    Yii::$app->session->setFlash('error', 'Отсутствует номер плавки!');
                    return false;
                }
                if(!isset($dataItem[2])){
                    Yii::$app->session->setFlash('error', 'Отсутствует номер пробы!');
                    return false;
                }

                $next_sample_number = Samples::find()->where(['task_id' => $task->id])->count() + 1;

                // сравниваем id таски и номер плавки из спектрометра


                if(
                    !(
                        (int)$task->stoves_id == (int)$dataItem[0]
                        and
                        (int)$task->task_number == (int)$dataItem[1]
                        and
                        (int)$next_sample_number == (int)$dataItem[2]
                    )
                ){

                    $excel_title = $dataItem[0]."-".$dataItem[1]."-".$dataItem[2];
                    $task_title = $task->stoves_id."-".$task->task_number."-".$next_sample_number;

                    Yii::$app->session->setFlash('error', 'Несовпадение номера плавки! Номер в Excel: '.$excel_title.", должен быть: ".$task_title);
                    return false;
                }




                $sample = new Samples();
                $sample->file_id = $file->id;
                $sample->task_id = $task->id;
                $sample->status = Samples::NEW;
                $sample->_id = 1 + Samples::find()->where(['task_id' => $task->id])->count();
                $sample->name = $task->stoves_id . '-' . $task->task_number . '-' . $next_sample_number;
                $sample->save();

                Logs::write($sample, Logs::ACTION_SAMPLE_CREATE);

                for ($i = 1; $i < count($data[4]); $i++) {

                    $element = ChemicalElements::find()->where(['name' => $data[4][$i]])->one();

                    if($element){

                        $model = new ChemicalElementsToSpectrometer();
                        $model->task_id = $task->id;
                        $model->sample_id = $sample->id;
                        $model->element_id = $element->id;
                        $model->value = $data[5][$i] ?? null;
                        $model->save();
                    }
                }
            }
            Yii::$app->session->setFlash('success', 'Проба успешно загружена!');

            return true;

        } else {
            return false;
        }
    }
}