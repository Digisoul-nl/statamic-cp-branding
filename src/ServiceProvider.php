<?php

namespace Digisoul\CpBranding;

use Statamic\Providers\AddonServiceProvider;
use Statamic\Statamic;

class ServiceProvider extends AddonServiceProvider
{
    /*
     * Gepubliceerd naar public/vendor/statamic-cp-branding/ bij statamic:install.
     * Bewust geen $stylesheets: Statamic raakt daarvoor bij het opstarten de
     * cache aan, wat faalt zolang die nog niet bestaat (CI, verse installs).
     */
    protected $publishables = [
        __DIR__.'/../resources/css' => 'css',
        __DIR__.'/../resources/img' => 'img',
    ];

    public function register()
    {
        parent::register();

        $this->mergeConfigFrom(__DIR__.'/../config/cp-branding.php', 'cp-branding');
    }

    public function bootAddon()
    {
        $this->publishes([
            __DIR__.'/../config/cp-branding.php' => config_path('cp-branding.php'),
        ], 'cp-branding-config');

        if (! config('cp-branding.enabled')) {
            return;
        }

        $this->loadJsonTranslationsFrom(__DIR__.'/../lang');

        // Statamic laadt dit bestand op elke CP-pagina; de CSS zelf is beperkt
        // tot body.outside (inloggen, wachtwoord vergeten, 2FA).
        Statamic::externalStyle(
            '/vendor/'.$this->getAddon()->packageName().'/css/digisoul-cp.css?v='.md5((string) $this->getAddon()->version())
        );

        $this->applyWhiteLabel();
    }

    /*
     * Vult de white-label-instellingen van Statamic (vereist Pro), maar alleen
     * waar de site zelf niets heeft gezet. De logo's gelden alleen voor het
     * inlogscherm ('outside'); de navigatie in het CP blijft Statamic.
     */
    protected function applyWhiteLabel(): void
    {
        $img = '/vendor/'.$this->getAddon()->packageName().'/img';

        if (config('statamic.cp.custom_cms_name', 'Statamic') === 'Statamic') {
            config(['statamic.cp.custom_cms_name' => config('cp-branding.cms_name')]);
        }

        if (! config('statamic.cp.custom_logo_url')) {
            config(['statamic.cp.custom_logo_url' => ['outside' => "{$img}/digisoul-logo.svg"]]);
        }

        if (! config('statamic.cp.custom_dark_logo_url')) {
            config(['statamic.cp.custom_dark_logo_url' => ['outside' => "{$img}/digisoul-logo-white.svg"]]);
        }
    }
}
