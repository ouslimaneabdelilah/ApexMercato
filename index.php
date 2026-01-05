<?php
require_once "./app/core/Autoloading.php";
use App\Core\Http\Exception\Request;
use App\Core\Kernel;

$request = Request::createFormGlobals();
$kernel = new Kernel();
$response = $kernel->handle($request);
$response->send();