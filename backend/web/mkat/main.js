document.slideout = new Slideout({
    'panel': document.getElementById('panel'),
    'menu': document.getElementById('menu'),
    'padding': 300,
    'tolerance': 70,
    'touch': false,
    'side': 'left'
});

document.menuOpeners = document.getElementsByClassName('filters-open');

for (var i = 0; i < document.menuOpeners.length; i++) {
    document.menuOpeners[i].addEventListener('click', function (event) {
        document.slideout.toggle();
    });
}

const mobileScreen = window.matchMedia("(max-width: 990px )");
$(document).ready(function () {

    $(document).on('click', '.clickable-row', function(e) {
        // исключаем клики по ссылкам и интерактивным элементам внутри строки
        if (!$(e.target).is('a, button, i, input, label')) {
            const url = $(this).data('url');
            if (url) {
                window.location.href = url;
            }
        }
    });

    $('#menu').show();

    $(".dashboard-nav-dropdown-toggle").click(function () {
        $(this).closest(".dashboard-nav-dropdown")
            .toggleClass("show")
            .find(".dashboard-nav-dropdown")
            .removeClass("show");
        $(this).parent()
            .siblings()
            .removeClass("show");
    });
    $(".menu-toggle").click(function () {
        if (mobileScreen.matches) {
            $(".dashboard-nav").toggleClass("mobile-show");
        } else {
            $(".dashboard").toggleClass("dashboard-compact");
        }
    });


    ///////////////////////////////////////
    if (document.currentStatusData) {

        document.intervalID = setInterval(intervalChecker, 3000);

        function intervalChecker() {

            $.ajax({
                method: "POST",
                dataType: 'json',
                url: "/tasks/change-status-check",
                data: {
                    item_id: document.currentStatusData['item_id'],
                    status_id: document.currentStatusData['status_id'],
                }
            }).done(function (data) {

                if (data.updated) {

                    clearInterval(document.intervalID);

                    Swal.fire({
                        title: 'Изменился статус плавки ' +
                            '<span class="badge bg-'+data.page_status_style+'">'+data.page_status_caption+'</span> ' +
                            '<br/>→<br/> ' +
                            '<span class="badge bg-'+data.actual_status_style+'">'+data.actual_status_caption+'</span>',
                        confirmButtonText: "Ок",
                    }).then((result) => {
                        window.location.reload();
                    });

                }

            });

        }

    }

    ///////////////////////////////////////

    if (document.currentSampleData) {
        document.intervalSample = setInterval(intervalSampleChecker, 3000);

        function intervalSampleChecker() {

            $.ajax({
                method: "POST",
                dataType: 'json',
                url: "/tasks/sample-check",
                data: {
                    item_id: document.currentSampleData['item_id'],
                    sample_id: document.currentSampleData['sample_id'],
                }
            }).done(function (data) {
                if (data.updated) {
                    clearInterval(document.intervalSample);
                    Swal.fire({
                        title: 'Получен новый анализ пробы!',
                        confirmButtonText: "Ок",
                    }).then((result) => {
                        window.location.reload();
                    });

                }
            });

        }

    }

    ///////////////////////////////////////

    if (document.currentDetailsData) {
        document.intervalDetails = setInterval(intervalDetailsChecker, 3000);

        function intervalDetailsChecker() {

            $.ajax({
                method: "POST",
                dataType: 'json',
                url: "/tasks/details-check",
                data: {
                    item_id: document.currentDetailsData['item_id'],
                    details_ids: document.currentDetailsData['details_ids'],
                }
            }).done(function (data) {
                if (data.updated) {
                    clearInterval(document.intervalDetails);
                    Swal.fire({
                        title: 'В задание добавлен новый куст!',
                        confirmButtonText: "Ок",
                    }).then((result) => {
                        window.location.reload();
                    });

                }
            });

        }

    }

    var triggerTabList = [].slice.call(document.querySelectorAll('#interface-tabs button'));

    triggerTabList.forEach(function (triggerEl) {
        var tabTrigger = new bootstrap.Tab(triggerEl)
        triggerEl.addEventListener('click', function (event) {
            var tab_name = $(event.target).attr("aria-controls");


            // location.hash = tab_name;

            let url = new URL(window.location.href);

            if (!(url.searchParams.has('tab_name'))) {
                url.searchParams.append('tab_name', tab_name);
            } else {
                url.searchParams.set('tab_name', tab_name);
            }
            history.pushState({}, '', url.href)

            event.preventDefault();
            tabTrigger.show()
        });
    });

    const chartCanvas = document.getElementById('myChart');

    if (chartCanvas) {

        const DATA_COUNT = 7;
        const NUMBER_CFG = {count: DATA_COUNT, rmin: 1, rmax: 1, min: -100, max: 100};

        const config = {
            type: 'scatter',
            data: { datasets: [ ] },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Отчет по пробам'
                    }
                },
                scales: {
                    x: {
                        type: 'linear',
                        position: 'left',
                        ticks: { },
                        title: {
                            display: true,
                            text: 'ID плавки'
                        }
                    },
                    y: {
                        type: 'linear',
                        position: 'left',
                        ticks: { },
                        title: {
                            display: true,
                            text: 'Вес модификатора'
                        }
                    },
                    y2: {
                        type: 'linear',
                        position: 'right',
                        ticks: { },
                        grid: { drawOnChartArea: false },
                        title: {
                            display: true,
                            text: 'Содержание элемента'
                        }
                    }
                }
            },
        };

        document.chart = new Chart(chartCanvas, config);

    }





});


console.log($(".filepond"));


if ($(".filepond").length) {


    FilePond.registerPlugin(
        FilePondPluginImagePreview,
        FilePondPluginFileValidateType,
        FilePondPluginFileValidateSize,
        FilePondPluginFilePoster,

        FilePondPluginImageExifOrientation,
        FilePondPluginImageCrop,
        FilePondPluginImageResize,
        FilePondPluginImageTransform,
        FilePondPluginImageEdit
    );


    var preview = $('#image_upload_preview').attr("data-preview");

    var files = [];
    if (preview) {
        files = [{source: preview}]
    }


    document.filesWidget = FilePond.create(
        document.querySelector('input.filepond'),
        {
            labelIdle: `<span class="filepond--label-action">Выберите jpeg-файл</span>`,
            storeAsFile: true,
            imageValidateSizeMinWidth: 100,
            imageValidateSizeMinHeight: 100,
            imageValidateSizeMaxWidth: 2500,
            imageValidateSizeMaxHeight: 2350,
            imageValidateSizeLabelFormatError: 'Формат изображения не поддерживается',
            imageValidateSizeLabelImageSizeTooSmall: 'Изображение слишком мало',
            imageValidateSizeLabelImageSizeTooBig: 'Изображение слишком велико',
            imageValidateSizeLabelExpectedMinSize: 'Минимальный размер - {minWidth} × {minHeight}',
            imageValidateSizeLabelExpectedMaxSize: 'Максимальный размер - {minWidth} × {minHeight}',

            imagePreviewHeight: 100,
            imagePreviewWidth: 100,
            imageCropAspectRatio: '1:1',
            imageResizeTargetWidth: 200,
            imageResizeTargetHeight: 200,

            stylePanelLayout: 'compact circle',
            styleLoadIndicatorPosition: 'center bottom',
            styleProgressIndicatorPosition: 'right bottom',
            styleButtonRemoveItemPosition: 'center bottom',
            styleButtonProcessItemPosition: 'right bottom',

            files: files,
        }
    );

    $('.filepond--credits').hide();



}

function updateURLParameter(url, param, paramVal) {
    var newAdditionalURL = "";
    var tempArray = url.split("?");
    var baseURL = tempArray[0];
    var additionalURL = tempArray[1];
    var temp = "";
    if (additionalURL) {
        tempArray = additionalURL.split("&");
        for (var i = 0; i < tempArray.length; i++) {
            if (tempArray[i].split('=')[0] != param) {
                newAdditionalURL += temp + tempArray[i];
                temp = "&";
            }
        }
    }
    var rows_txt = temp + "" + param + "=" + paramVal;
    var newURL = baseURL + "?" + newAdditionalURL + rows_txt;
    window.history.replaceState('', '', newURL);
    return true;
}

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".swal-confirm").forEach(button => {
        button.addEventListener("click", function () {
            let url = this.getAttribute("data-url");
            let title = this.getAttribute("data-title") || "Подтверждение";
            let message = this.getAttribute("data-message") || "Вы уверены?";
            let icon = this.getAttribute("data-icon") || "warning";

            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Да",
                cancelButtonText: "Отмена"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url; // Переход на URL после подтверждения
                }
            });
        });
    });
});