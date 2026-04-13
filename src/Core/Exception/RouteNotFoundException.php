<?php

namespace App\Core\Exception;

use App\Core\Enum\HttpStatusCode;
use Exception;

class RouteNotFoundException extends Exception
{
    protected $message = '404 Not Found';
    protected $code = HttpStatusCode::NOT_FOUND->value;
}
