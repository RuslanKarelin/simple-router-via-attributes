<?php

namespace App\Core;

use App\Core\Interface\IClassParser;

class ClassParser implements IClassParser
{
    public function parseClassByFilePath(string $path): ?string
    {
        $phpCode = file_get_contents($path);
        $tokens = token_get_all($phpCode);
        $className = '';
        $nameSpace = '';

        foreach ($tokens as $i => $token) {
            if (is_array($token)) {
                if ($token[0] === T_NAMESPACE) {
                    $nameSpace = $tokens[$i + 2][1];

                    continue;
                }

                if ($token[0] === T_CLASS) {
                    $className = $tokens[$i + 2][1];

                    continue;
                }

                if ($className !== '' && $nameSpace !== '') {
                    break;
                }
            }
        }

        return !empty($nameSpace) && !empty($className) ? $nameSpace . '\\' . $className : null;
    }
}
