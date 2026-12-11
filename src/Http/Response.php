<?php

namespace Firewwdev\Router\Http;

class Response
{

    public function __construct(
        private int $status_code,
        private array $headers,
        private string $body,
        
    )
    {
        $this -> status_code = $status_code ?? 200;
        $this -> headers = $headers;
        $this -> body = $body;
    }

    // -> Envia a resposta para o cliente
    public function send()
    {

        http_response_code($this -> status_code);

        foreach($this -> headers as $header_key => $header_value){
            header("$header_key: $header_value");
        }

        echo $this -> body;

    }

    // -> Formato de resposta para HTML
    public static function html(string $html, int $status_code = 200): self
    {


        return new self(
            $status_code, 
            ['Content-Type' => 'text/html; charset=UTF-8'],
            $html,
        );

    }

    // -> Formato de resposta para JSON
    public static function json(array $json_data, int $status_code = 200)
    {

        return new self(
            $status_code, 
            ['Content-Type' => 'application/json'],
            json_encode($json_data),
        );

    }

}