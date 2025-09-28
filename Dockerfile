FROM dunglas/frankenphp:latest

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Copy composer files first for better Docker layer caching
COPY composer.json composer.lock* /app/

# Set working directory
WORKDIR /app

# Install git if needed
RUN apt-get update && \
    apt-get install -y git && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*
    
# Install dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction


# Copy the rest of the application
COPY . /app

# Expose port
EXPOSE 80

# Start the server
CMD ["frankenphp", "php-server", "--root=/app", "--worker=/app/worker.php", "--listen=:80"]