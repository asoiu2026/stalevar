<?php
$recorderType = 'audio';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Demo of jQuery AV Recorder</title>
</head>

<body>
<div class="col-xs-12 col-md-6 col-md-offset-3">
    <br/><br/>
    <select id="audioVideoControl" class="form-control">
        <option value="1">Audio Only</option>
        <option value="2" <?= ($recorderType == "video") ? "selected" : ""; ?>>Audio & Video</option>
    </select>
    <br/>
    <div id="avRecorder-fallback-ajax-wrapper"></div>
    <div id="avRecorder" class=""></div>
</div>

<script type="text/javascript">
    <?php if($recorderType == "video"){ ?>
    var audio = true;
    var video = true;
    <?php }else{ ?>
    var audio = true;
    var video = false;
    <?php } ?>
    document.addEventListener('DOMContentLoaded', function(){
        createRecorder();

        var browserUserAgent = navigator.userAgent;
        if(browserUserAgent.includes("Safari") == true && browserUserAgent.includes("Chrome") == false){
            $("#audioVideoControl option")[1].remove();
        }else if(browserUserAgent.includes("Edge") == true || browserUserAgent.includes("MSIE ") == true || browserUserAgent.includes("Trident") == true){
            $("#audioVideoControl option")[1].remove();
        }

        $("#audioVideoControl").change(function(){
            if($(this).val() == 1){
                audio = true;
                video = false;
                window.location = "/test/record?recorderType=audio";
            }else if($(this).val() == 2){
                audio = true;
                video = true;
                window.location = "/jquery-av-recorder/examples/demo.php?recorderType=video";
            }
        });

        $("#avRecorder").bind('uploadFinished', function (event, data) {
            console.log("uploadFinished");
            console.log(data);
        });
    });

    function createRecorder(){
        $("#avRecorder").AvRecorder('avRecorder',{
            constraints: {
                audio: audio,
                video: video,
                video_resolution: "320"
            },
            file: null,
            time_limit: "1800",
            server_upload_endpoint: "/test/record"  //Will be appended to the window.orign that the request is coming from.
        });
    };

</script>
</body>

</html>