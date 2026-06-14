<?php

namespace console\daemons;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;


class MyWebSocketServer implements MessageComponentInterface
{

    private $clients;
    public function __construct()
    {
        $this->clients = new \SplObjectStorage;
    }

    public function onOpen(ConnectionInterface $conn)
    {

        // Логика, выполняемая при открытии нового соединения
        echo 'New connect' . PHP_EOL;
        $this->clients->attach($conn);


    }


    public function onMessage(ConnectionInterface $from, $msg)
    {

        // Логика, выполняемая при получении сообщения от клиента

        $from->send('Server received: ' . $msg);
        if ($msg == 'ping') {
            $from->send('pong');
        }



        foreach ($this->clients as $client) {
            if ($from !== $client) {
                // The sender is not the receiver, send to each client connected
                $client->send($msg);
            }
        }

    }


    public function onClose(ConnectionInterface $conn)
    {
        $this->clients->detach($conn);
        // Логика, выполняемая при закрытии соединения
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e)
    {

        // Логика, выполняемая при возникновении ошибки

        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }

}
