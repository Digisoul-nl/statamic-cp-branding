# Digisoul CP Branding

Digisoul-branding voor het inlogscherm van het Statamic Control Panel (v6):
logo, merkkleuren en letter op inloggen, wachtwoord vergeten en 2FA. Het CP zelf
en de navigatie blijven Statamic.

## Installeren

```bash
composer require digisoul/statamic-cp-branding
```

Vereist `STATAMIC_PRO_ENABLED=true`: zonder Pro negeert Statamic de logo's en de
naam (de kleuren werken dan wel). Bij `composer install` publiceert Statamic de
CSS en logo's naar `public/vendor/statamic-cp-branding/`.

## Wat het doet

- laadt `resources/css/digisoul-cp.css` in het CP; alle regels zijn beperkt tot
  `body.outside`, dus alleen de schermen buiten het CP veranderen;
- zet `statamic.cp.custom_cms_name` op "Digisoul CMS" en de logo's voor het
  inlogscherm (licht en donker), **alleen** als de site die zelf niet heeft gezet;
- vervangt de ondertitel "Sign into your Statamic Control Panel" (`lang/`).

## Instellen

| Variabele | Standaard | |
|---|---|---|
| `DIGISOUL_CP_BRANDING` | `true` | `false` zet de branding uit op deze site |
| `DIGISOUL_CP_BRANDING_NAME` | `Digisoul CMS` | naam in tabtitel en CP |

## Aanpassen

Pas de bestanden in deze repo aan, tag een nieuwe versie en draai op elke site
`composer update digisoul/statamic-cp-branding`. Test lokaal op een `.test`-site
in licht en donker (`/cp/auth/login`) voordat je tagt.
