<?php

namespace backend\controllers;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;


class ExcelController extends SiteController
{
    public function actionIndex()
    {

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

}
