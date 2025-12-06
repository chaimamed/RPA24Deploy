# 🚀 Free Deployment Guide for RPA24IntegratorWeb

This guide covers multiple **FREE** hosting options for your Laravel application.

## 📋 Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm (for building assets)
- Git repository (GitHub, GitLab, or Bitbucket)

---

## 🎯 Option 1: Render.com (Recommended - Easiest)

**Free Tier:**
- 750 hours/month (enough for 24/7)
- 512 MB RAM
- Free SSL certificate
- Automatic deployments from Git

### Steps:

1. **Push your code to GitHub/GitLab/Bitbucket**

2. **Go to [Render.com](https://render.com) and sign up**

3. **Create a New Web Service:**
   - Connect your repository
   - Choose "Web Service"
   - Select your repository

4. **Configure Build Settings:**
   ```
   Build Command: composer install --no-dev --optimize-autoloader && npm ci && npm run build
   Start Command: php artisan serve --host=0.0.0.0 --port=$PORT
   ```

5. **Environment Variables:**
   Add these in Render dashboard:
   ```
   APP_NAME=RPA24Integrator
   APP_ENV=production
   APP_KEY= (run: php artisan key:generate)
   APP_DEBUG=false
   APP_URL=https://your-app-name.onrender.com
   
   DB_CONNECTION=sqlite
   DB_DATABASE=/opt/render/project/src/database/database.sqlite
   
   LOG_CHANNEL=stack
   ```

6. **Important:** Create a `render.yaml` file (see below)

7. **Deploy!** Render will automatically deploy on every push.

---

## 🎯 Option 2: Railway.app

**Free Tier:**
- $5 credit/month (usually enough for small apps)
- Easy setup
- Automatic deployments

### Steps:

1. **Go to [Railway.app](https://railway.app) and sign up**

2. **Create New Project → Deploy from GitHub**

3. **Add Environment Variables:**
   ```
   APP_ENV=production
   APP_KEY= (generate with: php artisan key:generate)
   APP_DEBUG=false
   APP_URL=https://your-app.up.railway.app
   DB_CONNECTION=sqlite
   ```

4. **Railway will auto-detect Laravel and deploy**

5. **For database persistence**, Railway provides PostgreSQL for free (you'd need to update config)

---

## 🎯 Option 3: Fly.io

**Free Tier:**
- 3 shared-cpu VMs
- 3GB persistent volume storage
- 160GB outbound data transfer

### Steps:

1. **Install Fly CLI:**
   ```bash
   powershell -Command "iwr https://fly.io/install.ps1 -useb | iex"
   ```

2. **Login:**
   ```bash
   fly auth login
   ```

3. **Initialize Fly.io:**
   ```bash
   fly launch
   ```

4. **Deploy:**
   ```bash
   fly deploy
   ```

5. **Create a `fly.toml` file** (see configuration below)

---

## 🎯 Option 4: 000webhost / InfinityFree

**Free Tier:**
- Traditional PHP hosting
- No Git integration (manual upload)
- Limited features

### Steps:

1. **Build your assets locally:**
   ```bash
   npm run build
   composer install --no-dev --optimize-autoloader
   ```

2. **Upload files via FTP** (except `node_modules`, `vendor`, `.git`)

3. **Set permissions:**
   - `storage/` and `bootstrap/cache/` → 755

4. **Create `.env` file** on server with production settings

---

## 📝 Required Configuration Files

### For Render.com - Create `render.yaml`:

```yaml
services:
  - type: web
    name: rpa24-integrator
    env: php
    buildCommand: composer install --no-dev --optimize-autoloader && npm ci && npm run build && php artisan migrate --force
    startCommand: php artisan serve --host=0.0.0.0 --port=$PORT
    envVars:
      - key: APP_ENV
        value: production
      - key: APP_DEBUG
        value: false
      - key: DB_CONNECTION
        value: sqlite
      - key: LOG_CHANNEL
        value: stack
```

### For Fly.io - Create `fly.toml`:

```toml
app = "your-app-name"
primary_region = "iad"

[build]
  builder = "paketobuildpacks/builder:base"

[env]
  APP_ENV = "production"
  APP_DEBUG = "false"
  DB_CONNECTION = "sqlite"

[[services]]
  http_checks = []
  internal_port = 8080
  processes = ["app"]
  protocol = "tcp"
  script_checks = []

  [services.concurrency]
    hard_limit = 25
    soft_limit = 20
    type = "connections"

  [[services.ports]]
    force_https = true
    handlers = ["http"]
    port = 80

  [[services.ports]]
    handlers = ["tls", "http"]
    port = 443

  [[services.tcp_checks]]
    grace_period = "1s"
    interval = "15s"
    restart_limit = 0
    timeout = "2s"

[[vm]]
  cpu_kind = "shared"
  cpus = 1
  memory_mb = 256
```

---

## 🔧 Pre-Deployment Checklist

### 1. Generate Application Key:
```bash
php artisan key:generate
```

### 2. Build Assets:
```bash
npm install
npm run build
```

### 3. Optimize for Production:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 4. Update `.gitignore` (if needed):
Make sure these are ignored:
```
/node_modules
/vendor
.env
.env.backup
.phpunit.result.cache
```

### 5. Database Setup:
- For SQLite: Ensure `database/database.sqlite` exists
- For MySQL/PostgreSQL: Update `.env` with database credentials

---

## 🌐 Database Options (If moving from SQLite)

### Free Database Hosting:

1. **PlanetScale** (MySQL) - Free tier available
2. **Supabase** (PostgreSQL) - Free tier available
3. **ElephantSQL** (PostgreSQL) - Free tier available
4. **Railway** - Provides free PostgreSQL

To switch to MySQL/PostgreSQL, update your `.env`:
```env
DB_CONNECTION=mysql  # or pgsql
DB_HOST=your-host
DB_PORT=3306
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password
```

---

## 🚨 Important Notes

1. **SQLite on Free Hosting:**
   - SQLite works but may have write limitations on some platforms
   - Consider upgrading to MySQL/PostgreSQL for production

2. **Storage:**
   - Free tiers usually have ephemeral storage (data may be lost on restart)
   - Use external storage (S3, Cloudinary) for file uploads

3. **Queue Workers:**
   - Most free tiers don't support background workers
   - Consider using database queue driver instead of Redis

4. **Email Configuration:**
   - Use free services like Mailtrap, SendGrid (free tier), or Mailgun

5. **SSL Certificates:**
   - Most platforms provide free SSL automatically

---

## 🎓 Recommended: Render.com Setup

**Why Render.com?**
- ✅ Easiest setup
- ✅ Free SSL
- ✅ Git integration
- ✅ Good free tier
- ✅ Automatic deployments

**Quick Start:**
1. Push code to GitHub
2. Connect to Render
3. Add environment variables
4. Deploy!

---

## 📞 Need Help?

- Render Docs: https://render.com/docs
- Railway Docs: https://docs.railway.app
- Fly.io Docs: https://fly.io/docs
- Laravel Deployment: https://laravel.com/docs/deployment

---

## ✅ Post-Deployment

After deployment, don't forget to:
1. Run migrations: `php artisan migrate --force`
2. Seed database (if needed): `php artisan db:seed --force`
3. Create storage link: `php artisan storage:link`
4. Test your application!

Good luck with your deployment! 🚀

