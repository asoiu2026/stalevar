var conn = new WebSocket('wss://optic-energo-backend.hhack.ru/ws');

conn.onmessage = function (e) {
    console.log('Response:' + e.data);
};
conn.onopen = function (e) {

    alert("Соединение установлено.");

    console.log("Connection established!");
    console.log('Hey!');
    conn.send('Hey!');
};

conn.onclose = function (event) {
    if (event.wasClean) {
        console.log('Соединение закрыто чисто');
    } else {
        console.log('Обрыв соединения'); // например, "убит" процесс сервера
    }
    console.log('Код: ' + event.code + ' причина: ' + event.reason);
};
conn.onmessage = function (event) {
    console.log("Получены данные " + event.data);
};

conn.onerror = function (error) {
    console.log("Ошибка " + error.message);
};


let timerId = setInterval(function () {
    conn.send('ping');

    //console.log(5000);

}, 5000);

function transmitMessage() {
    let message = document.getElementById('message');
    conn.send(message.value + " " + document.user_id);
}