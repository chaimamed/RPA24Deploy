#!/bin/bash
# Deployment Preparation Script
# Run this before deploying to ensure everything is ready

echo "🚀 Preparing Laravel application for deployment..."

# Check if .env exists
if [ ! -f .env ]; then
    echo "⚠️  .env file not found. Creating from .env.example..."
    if [ -f .env.example ]; then
        cp .env.example .env
        echo "✅ Created .env file. Please update it with your production values!"
    else
        echo "❌ .env.example not found. Please create .env manually."
        exit 1
    fi
fi

# Generate app key if not set
if ! grep -q "APP_KEY=base64:" .env 2>/dev/null; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

# Install dependencies
echo "📦 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "📦 Installing NPM dependencies..."
npm ci

# Build assets
echo "🏗️  Building frontend assets..."
npm run build

# Run migrations (optional - comment out if you want to run manually)
# echo "🗄️  Running database migrations..."
# php artisan migrate --force

# Clear and cache config
echo "⚙️  Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create storage link
echo "🔗 Creating storage symlink..."
php artisan storage:link || true

# Ensure database exists (for SQLite)
if [ "$DB_CONNECTION" = "sqlite" ] || grep -q "DB_CONNECTION=sqlite" .env 2>/dev/null; then
    echo "🗄️  Ensuring SQLite database exists..."
    touch database/database.sqlite
    chmod 664 database/database.sqlite
fi

echo "✅ Deployment preparation complete!"
echo ""
echo "📝 Next steps:"
echo "   1. Review and update .env with production values"
echo "   2. Push your code to GitHub/GitLab"
echo "   3. Follow the deployment guide in DEPLOYMENT_GUIDE.md"
echo ""

