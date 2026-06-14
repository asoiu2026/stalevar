<?php

namespace backend\controllers;

use backend\helpers\ExcelHelper;
use backend\models\db\ChemicalElements;
use backend\models\db\ChemicalElementsToMaterial;
use backend\models\db\ChemicalElementsToSpectrometer;
use backend\models\db\PlannedTask;
use backend\models\db\PlannedTaskModifier;
use backend\models\db\Samples;
use backend\models\search\LogsSearchModel;
use backend\models\search\ReportSmeltSearchModel;
use common\models\User;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;


class ReportsController extends SiteController
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'editor'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['logs'],
                        'roles' => ['admin'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['logs'],
                        'roles' => ['admin', 'technologist', 'controller'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['logs'],
                        'roles' => ['admin', 'technologist', 'controller'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index'],
                        'roles' => ['admin', 'technologist', 'controller'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {

        $this->view->title = 'Отчеты в системе';

        $this->view->params['breadcrumbs'] = [
            "#" => $this->view->title
        ];



        return $this->render('index', [

            ]);

    }

    public function actionLogs()
    {

        $this->view->params['breadcrumbs'] = [
            "#" => 'Отчеты. Действия в системе'
        ];

        $users = ArrayHelper::map(User::find()->asArray()->all(), 'id', 'username');

        $searchModel = new LogsSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('logs', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'users' => $users
        ]);
    }

    public function actionSmelt()
    {
        //Отчет номер 2
        $this->view->params['breadcrumbs'] = [
            "#" => 'Отчеты. Отчет по плавкам'
        ];

        $this->view->params['container_class'] = 'container-fluid container-contrast';

        $searchModel = new ReportSmeltSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('smelt',
            [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
    }

    public function actionSamples()
    {

        $this->view->params['breadcrumbs'] = [
            "#" => 'Отчет по пробам'
        ];

        $this->view->params['container_class'] = 'container-fluid container-contrast';

        $currentChemicalElement = Yii::$app->request->get('chemical_element', 1);
        $chemicalElements = ArrayHelper::map(ChemicalElements::find()->asArray()->all(), 'id', 'name');


        $tasks = PlannedTask::find()->all();

        $modifier_dataset_prepared = [];
        $modifier_dataset_info = [];

        $samples_dataset_prepared = [];
        $samples_dataset_info = [];

        $samples_1_dataset_prepared = [];
        $samples_1_dataset_info = [];

        $samples_2_dataset_prepared = [];
        $samples_2_dataset_info = [];

        $samples_3_dataset_prepared = [];
        $samples_3_dataset_info = [];

        $samples_f_dataset_prepared = [];
        $samples_f_dataset_info = [];

        foreach ($tasks as $task) {

            // modifiers
            foreach (PlannedTaskModifier::find()->where(['task_id' => $task['id']])->all() as $modifier) {
                $modifier_dataset_prepared[] = [$task['id'], $modifier->mass_modifier];
                $modifier_dataset_info[] = [
                    'name' => $modifier->modifier->name
                ];
            }

            $material_norm = ChemicalElementsToMaterial::find()->select(['min', 'max'])
                ->where(['element_id' => $currentChemicalElement])
                ->andWhere(['material_id' => $task->material_id])
                ->asArray()
                ->one();

            if (!($material_norm)) {
                continue;
            }


            // samples
            foreach (Samples::find()->where(['task_id' => $task['id']])->all() as $sample) {

                $element_value = ChemicalElementsToSpectrometer::find()->select('value')
                    ->where(['sample_id' => $sample['id']])
                    ->andWhere(['task_id' => $task['id']])
                    ->andWhere(['element_id' => $currentChemicalElement])
                    ->scalar();

                if ($element_value) {

                    // all samples dataset
                    $samples_dataset_prepared[] = [$task['id'], $element_value];
                    $samples_dataset_info[] = [
                        'name' => $sample->name
                    ];

                    if ($sample->is_final) {
                        $samples_f_dataset_prepared[] = [$task['id'], $element_value];
                        $samples_f_dataset_info[] = ['name' => $sample->name, 'norm_min' => $material_norm['min'], 'norm_max' => $material_norm['max']];
                    } else

                        if ($element_value < $material_norm['min']) {
                            $samples_1_dataset_prepared[] = [$task['id'], $element_value];
                            $samples_1_dataset_info[] = ['name' => $sample->name, 'norm_min' => $material_norm['min'], 'norm_max' => $material_norm['max']];
                        } else if ($element_value > $material_norm['max']) {
                            $samples_3_dataset_prepared[] = [$task['id'], $element_value];
                            $samples_3_dataset_info[] = ['name' => $sample->name, 'norm_min' => $material_norm['min'], 'norm_max' => $material_norm['max']];
                        } else {
                            $samples_2_dataset_prepared[] = [$task['id'], $element_value];
                            $samples_2_dataset_info[] = ['name' => $sample->name, 'norm_min' => $material_norm['min'], 'norm_max' => $material_norm['max']];
                        }

                }

            }

        }


        return $this->render('samples',
            [
                'currentChemicalElement' => $currentChemicalElement,
                'chemicalElements' => $chemicalElements,

                'modifier_dataset_prepared' => $modifier_dataset_prepared,
                'modifier_dataset_info' => $modifier_dataset_info,

                'samples_1_dataset_prepared' => $samples_1_dataset_prepared,
                'samples_1_dataset_info' => $samples_1_dataset_info,

                'samples_2_dataset_prepared' => $samples_2_dataset_prepared,
                'samples_2_dataset_info' => $samples_2_dataset_info,

                'samples_3_dataset_prepared' => $samples_3_dataset_prepared,
                'samples_3_dataset_info' => $samples_3_dataset_info,

                'samples_f_dataset_prepared' => $samples_f_dataset_prepared,
                'samples_f_dataset_info' => $samples_f_dataset_info,

                'samples_dataset_prepared' => $samples_dataset_prepared,
                'samples_dataset_info' => $samples_dataset_info,
            ]
        );
    }

    public function actionExport()
    {

        parse_str(parse_url(Yii::$app->request->referrer, PHP_URL_QUERY), $params);
        Yii::$app->request->setQueryParams($params);

        $searchModel = new ReportSmeltSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $data = [];
        foreach ($dataProvider->getModels() as $model) {

            $dateCreated = ExcelHelper::getDateCreated($model);
            $dateStart = ExcelHelper::getDateStart($model);
            $dateEnd = ExcelHelper::getDateStart($model);
            $time_smelt = ExcelHelper::getTimeSmelt($model);
            $task_number = ExcelHelper::getTaskNumber($model);

            $stove = $model->stoves->name ?? '';
            $status = PlannedTask::getStatuses($model->status);
            $master = ExcelHelper::getMaster($model);

            $molder = ExcelHelper::getMolder($model);
            $lab = ExcelHelper::getLab($model);
            $assignee = ExcelHelper::getAssignee($model);
            $filler = ExcelHelper::getFiller($model);

            $material = ExcelHelper::getMaterial($model);
            $details = ExcelHelper::getDetails($model);

            $data[] = [
                $dateCreated,
                $dateStart,
                $dateEnd,
                $time_smelt,
                $task_number,

                $stove,
                $status,
                $master,

                $molder,
                $lab,
                $assignee,
                $filler,

                $material,
                $details,

                $model->count_bush,
                $model->count_details_bush,
                $model->min_weight,
                $model->temperature,
                $model->loading_fact,
            ];
        }



        $this->save($data);

    }
    public function save3(){
        $date = new \DateTime();
        $date->setTimezone(new \DateTimeZone('Europe/Moscow'));

        // data
        $methodology = 'Сталь_Mn_637.mth.';
        $userName = 'Иванова';

        $elements = [
            'C' => 0.7309,
            'Si' => 0.159,
            'Mn' => 14.786,
            'Cr' => 1.844,
            'Ni' => 0.0430,
        ];

        $number_sample = '2-603-1';
        $fullName = $date->format('Y-m-d') . ' Методика_'. $number_sample. $methodology;

        $spreadsheet = new Spreadsheet();

// Set document properties
        $spreadsheet->getProperties()->setCreator('Maarten Balliauw')
            ->setLastModifiedBy('Maarten Balliauw')
            ->setTitle('Office 2007 XLSX Test Document')
            ->setSubject('Office 2007 XLSX Test Document')
            ->setDescription('Test document for Office 2007 XLSX, generated using PHP classes.')
            ->setKeywords('office 2007 openxml php')
            ->setCategory('Test result file');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Анализ проб. ' . $date->format('Y-m-d') . ', ' . $date->format('H:i:s'))
            ->setCellValue('A2', 'Методика:' . $methodology)
            ->setCellValue('A3', 'Место проведения анализа: эм-кат')
            ->setCellValue('A4', 'Фамилия оператора:' . $userName)
            ->setCellValue('A5', 'Элемент')
            ->setCellValue('A6', $number_sample);

        $spreadsheet->getActiveSheet()->getStyle("5:1")->getFont()->setBold( true );
        //$spreadsheet->getActiveSheet()->getStyle("6:1")->getFont()->setBold( true );

        $i = 2;

        foreach ($elements as $key => $value) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue([$i, 5], $key);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue([$i, 6], $value);
            $spreadsheet->getActiveSheet()->getStyle("5:$i")->getFont()->setBold( true );
            $spreadsheet->getActiveSheet()->getStyle("6:$i")->getFont()->setBold( true );
            $i++;
        }


// Rename worksheet
        $spreadsheet->getActiveSheet()->setTitle('Лист1');

// Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $spreadsheet->setActiveSheetIndex(0);



        // Redirect output to a client’s web browser (Xls)

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="'.$fullName.'.xls"');
        header('Cache-Control: max-age=0');

        header('Cache-Control: max-age=1');


        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0

        $writer = IOFactory::createWriter($spreadsheet, 'Xls');
        $writer->save('php://output');
        exit;
    }

    public function save($data)
    {

        $spreadsheet = new Spreadsheet();

        // Set document properties
        $spreadsheet->getProperties()->setCreator('Stalevar')
            ->setLastModifiedBy('Stalevar')
            ->setTitle('Office 2007 XLSX Test Document')
            ->setSubject('Office 2007 XLSX Test Document')
            ->setDescription('Test document for Office 2007 XLSX, generated Stalevar.')
            ->setKeywords('office 2007 openxml php')
            ->setCategory('Stalevar');


        // Формирование шапки

        $i = 1;
        foreach (ReportSmeltSearchModel::getColumns() as $column) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue([$i, 1], $column);
            $i++;
        }

        $spreadsheet->getActiveSheet()->getStyle("1:1")->getFont()->setBold( true );

        for($i = 0; $i < count($data); $i++) {
            for ($j = 0; $j < count($data[$i]); $j++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue([$j+1, $i+2], $data[$i][$j]);
            }
        }

        // Rename worksheet
        $spreadsheet->getActiveSheet()->setTitle('Лист1');

        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $spreadsheet->setActiveSheetIndex(0);


        // Redirect output to a client’s web browser (Xls)

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . time() . '.xls"');
        header('Cache-Control: max-age=0');

        header('Cache-Control: max-age=1');

        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0

        $writer = IOFactory::createWriter($spreadsheet, 'Xls');
        $writer->save('php://output');

        exit;

    }


}