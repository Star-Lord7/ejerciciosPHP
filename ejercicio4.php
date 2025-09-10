<?php

interface OutputStrategy {
    public function show(string $message): void;
}

class ConsoleOutput implements OutputStrategy {
    public function show(string $message): void {
        echo "Consola: " . $message . PHP_EOL;
    }
}

class JsonOutput implements OutputStrategy {
    public function show(string $message): void {
        echo json_encode(["mensaje" => $message], JSON_PRETTY_PRINT) . PHP_EOL;
    }
}

class TxtOutput implements OutputStrategy {
    public function show(string $message): void {
        file_put_contents("mensaje.txt", $message . PHP_EOL, FILE_APPEND);
        echo "Mensaje guardado en mensaje.txt" . PHP_EOL;
    }
}

class Message {
    private OutputStrategy $strategy;

    public function __construct(OutputStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function setStrategy(OutputStrategy $strategy): void {
        $this->strategy = $strategy;
    }

    public function showMessage(string $text): void {
        $this->strategy->show($text);
    }
}

$message = new Message(new ConsoleOutput());
$message->showMessage("Hola mundo!");

// Cambiamos estrategia a JSON
$message->setStrategy(new JsonOutput());
$message->showMessage("Hola mundo!");

// Cambiamos estrategia a TXT
$message->setStrategy(new TxtOutput());
$message->showMessage("Hola mundo!");