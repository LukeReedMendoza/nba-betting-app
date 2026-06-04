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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Pro Quant NBA Betting Application

This is a full-stack Web and Mobile Application built on Laravel to track sports betting spreads...

(Your existing setup instructions go here)

---

## 🏥 Live Injury Engine & Offseason Maintenance

The Pro Quant Engine utilizes a hybrid architecture for tracking player availability and calculating Expected Value (+EV). It pairs a static local database of elite "needle-moving" players with a dynamic, real-time injury API.

### 📡 The API Pipeline
The system pulls real-time casualty reports from the official ESPN v3 API (`https://site.web.api.espn.com/...`). 
- **Timeless Architecture:** The endpoint automatically shifts between regular season, playoffs, and offseason status.
- **Keyless Integration:** Runs natively without requiring premium API subscriptions or authentication.
- **Failsafe Design:** Engineered to catch API timeouts and return empty arrays (`[]`) to prevent the engine from applying outdated or hallucinatory math penalties to the betting lines.

### 🛠️ Pre-Season Maintenance Checklist
While the live API updates automatically, the local impact registry (`PlayerSeeder.php`) requires a manual sync before opening night of a new NBA season to ensure accurate spread calculation:

1. **Roster Realignment (Trades):** 
   Elite players in the database are hardcoded to specific franchises via `team_id` (e.g., LeBron James maps to Lakers). If a Tier 1 or Tier 2 player changes teams during free agency, their `team_id` must be updated in `PlayerSeeder.php` before running `php artisan db:seed`.
2. **Impact Recalibration (EPM Shifts):** 
   Player values evolve. Tier weights (`epm`) must be audited to reflect the current season's advanced analytics. Breakout players should be upgraded, and declining veterans downgraded.
3. **Rookie Injection:** 
   Generational rookies who immediately alter team efficiency metrics must be appended to the seeder if they establish a Tier 2 or Tier 3 impact level.

### 🚀 Future Roadmap: Dynamic Roster Mapping
Currently, the system relies on local foreign keys (`team_id`) to apply penalties. A planned WMA architectural upgrade involves modifying the `getInjuryPenalty` logic to match the `team_name` string directly from the ESPN JSON payload. This will fully automate trade handling, eliminating the need to modify the local seeder when players switch franchises.