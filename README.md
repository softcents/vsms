<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


# Call Data & CDR Access

> **Note:** this server runs **FreeSWITCH**, not Asterisk. There is no
> `asteriskcdrdb` MySQL database and no Asterisk CDR tables. The instructions
> below describe how call data is actually stored on `vsms.softcents.com`.

## Where call records live

| Data | Location |
| --- | --- |
| Call records used by the application | PostgreSQL `vsms_softcents` → table `calls` |
| Raw FreeSWITCH CDRs | `/var/log/freeswitch/cdr-csv/Master.csv` inside the `voice-pro-freeswitch` container (`mod_cdr_csv`) |
| MySQL / MariaDB | Only `sms_panel` (SMS panel). Bound to `127.0.0.1`; not used for CDRs |

The CDR module in use is `mod_cdr_csv`
(`/etc/freeswitch/autoload_configs/cdr_csv.conf.xml`), not `mod_cdr_pg_csv`.

## Read-only database user (PostgreSQL)

```bash
sudo -u postgres psql -d vsms_softcents <<'SQL'
CREATE ROLE softcents LOGIN PASSWORD '<strong-password>';
GRANT CONNECT ON DATABASE vsms_softcents TO softcents;
GRANT USAGE ON SCHEMA public TO softcents;
GRANT SELECT ON calls TO softcents;
SQL
```

Verify:

```bash
psql -h 127.0.0.1 -U softcents -d vsms_softcents -c "SELECT count(*) FROM calls;"
```

The role can read `calls` only. Writes and every other table are denied.

## Allowing a remote host to read

Remote access is closed by default (`listen_addresses` is localhost and UFW
blocks 5432). To allow one specific host, e.g. `103.234.119.204`:

1. `postgresql.conf`: `listen_addresses = '*'`
2. `pg_hba.conf`: `host vsms_softcents softcents 103.234.119.204/32 scram-sha-256`
3. `ufw allow from 103.234.119.204 to any port 5432 proto tcp`
4. Restart PostgreSQL, then confirm with `ss -ltnp | grep 5432`

Never expose port 5432 to `Anywhere`.
