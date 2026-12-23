# Laravel Portfolio · Eduardo Lima

Public source for the [portfolio](https://eduardolima793.com/). The application uses Laravel, Filament, Blade, Tailwind CSS and MariaDB or MySQL. The public homepage presents software engineering for Dynamics 365, Power Platform, Dataverse and Azure.

The seed creates a sample profile. Live site content, uploaded media, contacts and hosting configuration belong to the private installation. The public checkout does not have the deployment workflow.

## Code organisation

- HTTP routes select explicit controller actions. `SetSiteLocale` sets the language before controllers and form validation run.
- `SiteContent` supplies the profile and page queries. Controllers pass that data to Blade templates.
- `PublicationBody` renders Markdown and parses optional project workflows. The Eloquent `published` scope applies the same publication rules across the public site.
- `SubmitContactMessage` stores the submission before calling `NotifyContact`. Filament uses the same service for eligible notification retries.

## Local development

Use PHP 8.4 with PDO MySQL, DOM, intl, GD, mbstring and ZIP, plus Composer 2, Node.js 22, and MySQL 8.4 or MariaDB 11.4. Create an empty local database and a dedicated local user, then copy `.env.example` to `.env` and set the connection details. Use `DB_CONNECTION=mariadb` for MariaDB or `mysql` for MySQL.

```sh
composer install
php artisan key:generate
php artisan migrate --seed
php artisan site:admin admin@example.test
npm ci
npm run build
php artisan serve
```

Open the address printed by Artisan and add `/admin` for the editorial panel.

Run `php artisan test` with `APP_ENV=testing` and a separate, disposable database named `eduardo_test`. The test account must only have access to that database. The suite recreates its tables.

The bundled Inter font is covered by the license in `docs/INTER-LICENSE.txt`. Dependencies retain their own licenses.

Architecture icons are used under the Microsoft terms listed in [the icon notice](public/architecture-icons/NOTICE.txt).
