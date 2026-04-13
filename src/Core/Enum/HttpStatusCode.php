<?php

namespace App\Core\Enum;

enum HttpStatusCode: int
{
    case OK = 200;
    case NOT_FOUND = 404;
    case SERVER_ERROR = 500;
}
