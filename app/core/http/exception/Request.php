<?php
namespace App\Core\Http\Exception;

class Request{
    public function __construct(public readonly array $get, public readonly array $post, public readonly array $server, public readonly array $files)
    {
    }
    public static function createFormGlobals():self{
        return new self($_GET,$_POST,$_SERVER,$_FILES);
    }
    public function getPath():string{
        $path = parse_url($this->server["REQUEST_URI"],PHP_URL_PATH);
        return trim($path,'/');
    }
    public function getMethod(){
        return strtoupper($this->server['REQUEST_METHOD']);
    }
    public function input(string $key,$default =null){
        return $this->post[$key] ?? $this->get[$key] ?? $default;
    }
    public function all(): array
{
    return array_merge($this->get, $this->post);
}


}