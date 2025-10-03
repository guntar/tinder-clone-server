# Tinder Clone Server

Backend server for **Tinder Clone App** built with **Laravel 12**.  
It handles user profiles, matchmaking, likes/dislikes, and scheduled notifications.

---

## Environment Configuration

Create or copy a `.env` file from the provided `env.example` in the project root:

```bash
cp env.example .env
```


> Adjust DB credentials, mail settings, and ports according to your local environment.

---

## Installation & Setup

1. Clone the repository:

```bash
git clone https://github.com/guntar/tinder-clone-server.git
cd tinder-clone-server
```

2. Composer install

```bash
composer install
```

3. Key Generate
```bash
php artisan key:generate
```

4. Migrate Database & Seed

```bash
php artisan migrate:fresh --seed
```



## Running the Server
> Adjust a port for you local config

1. Start the Laravel development server:

```bash
php artisan serve --host=127.0.0.1 --port=8090
```

## Scheduler / Cron Jobs
> Scheduled command: NotifyHighLikes — sends email if a user receives more than 50 likes.

1. Run manually:
```bash
php artisan schedule:run
```

> In production, set up a cron job to run every minute:
```bash
* * * * * cd /path/to/tinder-clone-server && php artisan schedule:run >> /dev/null 2>&1
```
---

## Testing API
Swagger UI: http://127.0.0.1:8090/api/documentation

> Add Secret Key from `.env` file into Authorize Value
```bash
SECRET_KEY=Da8M0LA7lKXvx+eJBNz1RuYIP6/JFCNNPePJP/JTzI-K7XreO0Mb57u1gyZ4nVXhsrzc77VlYGJGemQuQKQf0A+?
```

> Testing each endpoint api.

## Notes
1. MySQL must be running on 127.0.0.1:[PORT] with database tinder_app.

2. Mailtrap or local SMTP is recommended for testing emails.

3. Scheduler must be running to trigger high likes notification.


---

## Disclaimer

> **Note:** This Tinder Clone Server is built **for testing, learning, or demonstration purposes only**.  
> It is **not intended for commercial use**. Do not use it in production without proper modifications, security, and licensing.
