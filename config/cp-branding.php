<?php

return [

    /*
    | Zet de branding per site uit met DIGISOUL_CP_BRANDING=false.
    */
    'enabled' => env('DIGISOUL_CP_BRANDING', true),

    /*
    | Naam in de tabtitel en het CP. Alleen toegepast als de site zelf
    | statamic.cp.custom_cms_name niet heeft gezet (standaard "Statamic").
    */
    'cms_name' => env('DIGISOUL_CP_BRANDING_NAME', 'Digisoul CMS'),

];
