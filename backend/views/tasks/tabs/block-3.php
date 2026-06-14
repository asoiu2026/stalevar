<?php

?>

<div class="tab-pane fade <? if (Yii::$app->request->get('tab_name') == 'block-3') { ?>show active<? } ?>"
     id="block-3" role="tabpanel" aria-labelledby="pills-contact-tab">

    <h4>Аудиозапись</h4>
    <div class="body-content ms-2" id="audio-page">

        <div class="row mb-2">

            <div class="col-xs-12 col-md-6 col-md-offset-3">
                <div id="avRecorder-fallback-ajax-wrapper"></div>
                <div id="avRecorder" class=""></div>
            </div>

            <script type="text/javascript">

                document.addEventListener('DOMContentLoaded', function () {
                    createRecorder();
                    $("#avRecorder").bind('uploadFinished', function (event, data) {
                        location.reload();
                    });
                });

                function createRecorder() {
                    $("#avRecorder").AvRecorder('avRecorder', {
                        constraints: {
                            audio: true,
                            video: false,
                        },
                        file: null,
                        time_limit: "1800",
                        server_upload_endpoint: "/tasks/audio?task_id=<?=$model['id'];?>"
                    });
                };

            </script>

        </div>

        <div class="row">

            <ul class="list-group">
                <? foreach ($audioFiles as $audio) { ?>
                    <li class="list-group-item">
                        <p><?= substr($audio->datetime, 0, 19); ?></p>
                        <audio controls src="/uploads/audio/<?= $audio->file->name; ?>"></audio>
                    </li>
                <? } ?>
            </ul>

        </div>

    </div>

</div>