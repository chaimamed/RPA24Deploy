# Deployment Preparation Script for Windows PowerShell
# Run this before deploying to ensure everything is ready

Write-Host "🚀 Preparing Laravel application for deployment..." -ForegroundColor Cyan

# Check if .env exists
if (-not (Test-Path .env)) {
    Write-Host "⚠️  .env file not found. Creating from .env.example..." -ForegroundColor Yellow
    if (Test-Path .env.example) {
        Copy-Item .env.example .env
        Write-Host "✅ Created .env file. Please update it with your production values!" -ForegroundColor Green
    } else {
        Write-Host "❌ .env.example not found. Please create .env manually." -ForegroundColor Red
        exit 1
    }
}

# Generate app key if not set
$envContent = Get-Content .env -Raw
if ($envContent -notmatch "APP_KEY=base64:") {
    Write-Host "🔑 Generating application key..." -ForegroundColor Cyan
    php artisan key:generate --force
}

# Install dependencies
Write-Host "📦 Installing Composer dependencies..." -ForegroundColor Cyan
composer install --no-dev --optimize-autoloader --no-interaction

Write-Host "📦 Installing NPM dependencies..." -ForegroundColor Cyan
npm ci

# Build assets
Write-Host "🏗️  Building frontend assets..." -ForegroundColor Cyan
npm run build

# Clear and cache config
Write-Host "⚙️  Optimizing application..." -ForegroundColor Cyan
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create storage link
Write-Host "🔗 Creating storage symlink..." -ForegroundColor Cyan
php artisan storage:link 2>$null

# Ensure database exists (for SQLite)
$dbConnection = (Get-Content .env | Select-String "DB_CONNECTION=").ToString()
if ($dbConnection -match "DB_CONNECTION=sqlite" -or -not $dbConnection) {
    Write-Host "🗄️  Ensuring SQLite database exists..." -ForegroundColor Cyan
    if (-not (Test-Path database/database.sqlite)) {
        New-Item -Path database/database.sqlite -ItemType File -Force | Out-Null
    }
}

Write-Host "✅ Deployment preparation complete!" -ForegroundColor Green
Write-Host ""
Write-Host "📝 Next steps:" -ForegroundColor Yellow
Write-Host "   1. Review and update .env with production values"
Write-Host "   2. Push your code to GitHub/GitLab"
Write-Host "   3. Follow the deployment guide in DEPLOYMENT_GUIDE.md"
Write-Host ""

