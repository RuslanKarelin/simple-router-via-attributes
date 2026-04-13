<?php

namespace App\Core\Enum;

enum HeaderContentTypeEnum: string
{
    case JSON = 'application/json';
    case X_WWW_FORM_URLENCODED = 'application/x-www-form-urlencoded';
    case MULTIPART_FORM_DATA = 'multipart/form-data';
    case XML = 'application/xml';
    case HTML = 'text/html';
    case TEXT = 'text/plain';
}
