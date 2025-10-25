# Use official PHP with Apache image
FROM php:8.1-apache

# Enable mysqli extension
RUN docker-php-ext-install mysqli

# Copy project files to Apache document root
COPY . /var/www/html/

# Set permissions (optional)
RUN chown -R www-data:www-data /var/www/html/

# Expose port 1000 for Render (Render uses 1000 by default for web services)
EXPOSE 1000

# Start Apache in the foreground
CMD ["apache2-foreground"]
