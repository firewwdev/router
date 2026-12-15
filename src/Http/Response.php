<?php

namespace Firewwdev\Router\Http;

use JsonException;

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
    public function send(): void
    {

        http_response_code($this -> status_code);

        if($this -> status_code === 405){
            header('Allow: ');
        }

        foreach($this -> headers as $header_key => $header_value){
            header("$header_key: $header_value");
        }

        echo $this -> body;

    }

    // -> Formato de resposta para HTML
    public static function html(string $html, int $status_code = 200): self
    {

        // -> Retorna o próprio objeto response
        return new self(
            $status_code, 
            ['Content-Type' => 'text/html; charset=UTF-8'],
            $html,
        );

    }

    // -> Formato de resposta para JSON
    public static function json(array $json_data, int $status_code = 200): self
    {

        // -> Transforma o dado recebido em formato json
        $json_data = json_encode($json_data);

        // -> Lança um exception caso ocorra um erro na codificação do json
        if($json_data === false){
            throw new JsonException(json_last_error_msg(), json_last_error());
        }

        // -> Retorna o próprio objeto response
        return new self(
            $status_code, 
            ['Content-Type' => 'application/json; charset=utf-8'],
            $json_data,
        );

    }

}