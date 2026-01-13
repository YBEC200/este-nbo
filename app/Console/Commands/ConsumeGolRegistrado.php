<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use App\Models\Gol;
use Carbon\Carbon;

class ConsumeGolRegistrado extends Command
{
    protected $signature = 'rabbitmq:consume-gol';
    protected $description = 'Consume eventos de gol registrado y los guarda en PostgreSQL';

    public function handle()
    {
        $connection = new AMQPStreamConnection(
                        env('RABBITMQ_HOST', '127.0.0.1'),
                        env('RABBITMQ_PORT', 5672),
                        env('RABBITMQ_USER', 'guest'),
                        env('RABBITMQ_PASSWORD', 'guest'),
                        '/',
                        false,
                        'AMQPLAIN',
                        null,
                        'en_US',
                        60.0,   // connection_timeout
                        120.0,  // read_write_timeout (>= heartbeat * 2)
                        null,
                        false,
                        60      // heartbeat
                    );

        $channel = $connection->channel();

        $exchange = 'partido.eventos';
        $queue = 'cola.goles';

        $channel->exchange_declare(
            $exchange,
            'topic',
            false,
            true,
            false
        );

        $channel->queue_declare(
            $queue,
            false,
            true,
            false,
            false
        );

        $channel->queue_bind(
            $queue,
            $exchange,
            'evento.gol'
        );

        $this->info('Esperando eventos de gol...');

        $callback = function ($msg) {
    $data = json_decode($msg->body, true);

    Gol::create([
        'partido_id' => $data['match_id'],
        'jugador_id' => $data['payload']['jugador_id'],
        'equipo'     => $data['payload']['equipo'],
        'minuto'     => $data['payload']['minuto'],
        'occurred_at'=> Carbon::parse($data['occurred_at'])
    ]);

    $this->info('Gol registrado en la base de datos');

    $msg->getChannel()->basic_ack($msg->getDeliveryTag());
};

        $channel->basic_consume(
            $queue,
            '',
            false,
            false,
            false,
            false,
            $callback
        );

        while (true) {
            $channel->wait();
        }

        $channel->close();
        $connection->close();
    }
}
