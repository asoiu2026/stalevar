<html>
<head>
    <style>
        input, button { padding: 10px; }
    </style>
</head>
<body>
<input type="text" id="message" />
<button onclick="transmitMessage()">Send</button>
<script>
    document.user_id = <?=Yii::$app->user->id; ?>
</script>
</body>
</html>