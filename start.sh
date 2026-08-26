#!/bin/bash
# Metrics SEO Platform Docker Startup Script

set -e

echo "📈 Starting Metrics SEO Platform..."

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "❌ Docker is not running. Please start Docker first."
    exit 1
fi

# Check .env exists
if [ ! -f .env ]; then
    echo "⚠️  .env file not found. Creating from example..."
    if [ -f .env.example ]; then
        cp .env.example .env
        echo "📝 Please edit .env with your configuration"
    else
        echo "❌ No .env.example found. Create .env manually."
        exit 1
    fi
fi

# Build and start containers
echo "🔨 Building and starting containers..."
docker-compose up -d --build

# Wait for database to be ready
echo "⏳ Waiting for database to be ready..."
sleep 10

# Run migrations if needed
echo "🗄️  Running database migrations..."
docker-compose exec -T web php bin/migrate.php 2>/dev/null || echo "⚠️  Migration script not found or failed (may be OK on first run)"

# Check container status
echo ""
echo "📦 Container Status:"
docker-compose ps

echo ""
echo "✅ Metrics SEO Platform is running!"
echo ""
echo "🌐 Access points:"
echo "   Website:      http://localhost:8080"
echo "   Admin Panel:  http://localhost:8080/admin"
echo "   phpMyAdmin:   http://localhost:8081"
echo "   Database:     localhost:3306 (user: metrics, pass: metrics)"
echo ""
echo "📋 Useful commands:"
echo "   View logs:    docker-compose logs -f"
echo "   Stop:         docker-compose down"
echo "   Restart:      docker-compose restart"
echo "   Shell (web):  docker-compose exec web bash"
echo "   Shell (db):   docker-compose exec db bash"
echo "   Run migrate:  docker-compose exec web php bin/migrate.php"