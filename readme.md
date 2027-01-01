# Coast to Coast Communications

Online brochure site for underground fiber optic installation specialist.

## Local development

PHP 8.4.1+ and Composer are required. No database or frontend build is needed.

```shell
composer install
```

Copy `.env.example` to `.env`, then run:

```shell
php artisan key:generate
php artisan serve
```

Run the tests with `php artisan test`.

## Laravel Cloud and contact email

Deploy this repository as a Laravel PHP application. The site uses cookie
sessions, a file cache, and synchronous mail, so it does not require a database,
queue worker, or frontend build. Configure Cloud's build commands to run
`composer install --no-dev --optimize-autoloader` and `php artisan optimize`;
remove any default npm commands. If Cloud supplies different session, cache, or
queue settings, explicitly set `SESSION_DRIVER=cookie`, `CACHE_STORE=file`,
and `QUEUE_CONNECTION=sync`.

Configure these environment variables in Laravel Cloud before accepting contact
submissions:

- `MAIL_MAILER=smtp`
- `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, and `MAIL_PASSWORD`: credentials
  for your SMTP server.
- `MAIL_SCHEME`: use the scheme required by your provider (`smtp` for STARTTLS
  or `smtps` for implicit TLS).
- `MAIL_FROM_ADDRESS` and `MAIL_FROM_NAME`: an authorized sender for that server.
- `CONTACT_TO_ADDRESS`: the address that receives contact messages. It defaults
  to the address used by the previous site.

The form submits to this application, not a third-party form service. A working
SMTP server is still required to deliver email. Cloud's mail integrations may
override mail settings; ensure the effective mailer is your intended SMTP server.
Do not use the `log` or `array` mailer for production: they do not deliver
messages. Send a test submission and confirm it arrives after deployment. SMTP
acceptance does not guarantee final delivery; check the mail server for bounces.

Contact submissions are limited to five per IP per minute. With the default
file cache this limit is per application instance and resets on deployment or
restart. For a shared limit across replicas, configure a shared cache store.
