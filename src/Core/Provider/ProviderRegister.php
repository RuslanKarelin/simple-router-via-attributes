<?php

namespace App\Core\Provider;

use App\Core\Interface\IProvider;
use App\Core\Interface\IProviderRegister;

class ProviderRegister implements IProviderRegister
{
    private array $providerList = [
        RouteProvider::class,
        RequestProvider::class,
        ResponseProvider::class,
        TemplateEngineProvider::class,
    ];

    public function register(): void
    {
        $providerConfig = rootPath() . $_ENV['CONFIG_PATH'] . '/providers.php';

        if (file_exists($providerConfig)) {
            $providerList = require $providerConfig;
            $this->providerList = array_merge($this->providerList, $providerList);
        }

        /** @var IProvider $provider */
        foreach ($this->providerList as $provider) {
            (new $provider())->handle();
        }
    }
}
