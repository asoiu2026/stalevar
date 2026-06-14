<?php
    /** @var yii\web\View $this */
    $this->title = 'Отчет по пробам и модификаторам';
?>

<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">


        <?= \yii\helpers\Html::beginForm([''], 'get', []); ?>

        <div class="input-group mb-3">
            <?= \yii\helpers\Html::dropDownList("chemical_element", $currentChemicalElement, $chemicalElements, ['class' => 'form-control']); ?>
            <button class="btn btn-outline-primary" type="submit">Применить</button>
        </div>

        <?= \yii\helpers\Html::endForm() ?>

        <div style="height: 500px;">
            <canvas id="myChart"></canvas>
        </div>

        <script>
            waitForElement();
            function waitForElement() {
                if (typeof document.chart !== "undefined") {


                    document.modifier_data = <?=json_encode($modifier_dataset_prepared);?>;
                    document.modifier_info = <?=json_encode($modifier_dataset_info);?>;

                    document.sample_data = <?=json_encode($samples_dataset_prepared);?>;
                    document.sample_info = <?=json_encode($samples_dataset_info);?>;

                    document.sample_data_f = <?=json_encode($samples_f_dataset_prepared);?>;
                    document.sample_info_f = <?=json_encode($samples_f_dataset_info);?>;

                    document.sample_data_1 = <?=json_encode($samples_1_dataset_prepared);?>;
                    document.sample_info_1 = <?=json_encode($samples_1_dataset_info);?>;

                    document.sample_data_2 = <?=json_encode($samples_2_dataset_prepared);?>;
                    document.sample_info_2 = <?=json_encode($samples_2_dataset_info);?>;

                    document.sample_data_3 = <?=json_encode($samples_3_dataset_prepared);?>;
                    document.sample_info_3 = <?=json_encode($samples_3_dataset_info);?>;





                    document.chart.data.datasets.push({
                        label: 'Пробы (финальные)',
                        data: document.sample_data_f,
                        borderColor: '#2174e0',
                        backgroundColor: '#21ade0',
                        yAxisID: 'y2',
                        pointHoverRadius: 15,
                        pointRadius: 15,
                        pointStyle: "circle",
                    });

                    document.chart.data.datasets.push({
                        label: 'Пробы (меньше нормы)',
                        data: document.sample_data_1,
                        borderColor: '#e59350',
                        backgroundColor: '#eed36a',
                        yAxisID: 'y2',
                        pointHoverRadius: 15,
                        pointRadius: 15,
                        pointStyle: "circle",
                    });

                    document.chart.data.datasets.push({
                        label: 'Пробы (норма)',
                        data: document.sample_data_2,
                        borderColor: '#2a7029',
                        backgroundColor: '#80de7f',
                        yAxisID: 'y2',
                        pointHoverRadius: 15,
                        pointRadius: 15,
                        pointStyle: "circle",
                    });

                    document.chart.data.datasets.push({
                        label: 'Пробы (выше нормы)',
                        data: document.sample_data_3,
                        borderColor: '#a3032c',
                        backgroundColor: '#ef8578',
                        yAxisID: 'y2',
                        pointHoverRadius: 15,
                        pointRadius: 15,
                        pointStyle: "circle",
                    });

                    document.chart.data.datasets.push({
                        label: 'Модификаторы',
                        data: document.modifier_data,
                        borderColor: '#a25931',
                        backgroundColor: '#e88a57',
                        yAxisID: 'y',
                        pointHoverRadius: 25,
                        pointRadius: 25,
                        pointStyle: "rect",
                    });


                    document.chart.options.plugins.title.text = 'Диаграмма по <?=$chemicalElements[$currentChemicalElement];?>';

                    document.chart.options.plugins.tooltip = {
                        callbacks: {
                            footer: (tooltipItems) => {

                                // модификаторы
                                if (tooltipItems[0].datasetIndex == 4) {

                                    return "Модификатор\n" +
                                        "Наименование: "+document.modifier_info[tooltipItems[0].dataIndex]['name']+"\n" +
                                        "Масса: "+tooltipItems[0]['parsed']['y']+" кг.\n" +
                                        "ID плавки: "+tooltipItems[0]['parsed']['x']+""
                                        ;
                                }

                                //пробы финальные
                                if ((tooltipItems[0].datasetIndex >= 0) && (tooltipItems[0].datasetIndex <= 3)) {

                                    if (tooltipItems[0].datasetIndex == 0) var source = document.sample_info_f;
                                    if (tooltipItems[0].datasetIndex == 1) var source = document.sample_info_1;
                                    if (tooltipItems[0].datasetIndex == 2) var source = document.sample_info_2;
                                    if (tooltipItems[0].datasetIndex == 3) var source = document.sample_info_3;

                                    return "Проба\n" +
                                        "Наименование: "+source[tooltipItems[0].dataIndex]['name']+"\n" +
                                        "Значение: "+tooltipItems[0]['parsed']['y']+"\n" +
                                        "Норма минимум: "+source[tooltipItems[0].dataIndex]['norm_min']+"\n" +
                                        "Норма максимум: "+source[tooltipItems[0].dataIndex]['norm_max']+"\n" +
                                        "ID плавки: "+tooltipItems[0]['parsed']['x']+""
                                        ;

                                }

                            },
                        }
                    };

                    document.chart.update();

                } else { setTimeout(waitForElement, 250); }
            }
        </script>

    </div>
</div>