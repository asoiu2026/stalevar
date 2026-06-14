<?php

namespace console\controllers;

use console\daemons\MyWebSocketServer;
use yii\console\Controller;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;


class ServerController extends Controller
{
    public function actionStart()
    {


        $server = IoServer::factory(
            new HttpServer(
                new WsServer(
                    new MyWebSocketServer()
                )
            ),
            8080);

        $server->run();


    }
}