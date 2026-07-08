FROM php:8.2-apache

# Railway requires PORT environment variable
ENV PORT=80

# Disable conflicting MPM modules and enable only mpm_prefork
RUN a2dismod mpm_event mpm_worker mpm_winnt 2>/dev/null || true && \
    a2enmod mpm_prefork

# Enable mod_rewrite for clean URLs
RUN a2enmod rewrite

# Install required PHP extensions including PostgreSQL
RUN apt-get update && apt-get install -y     libpq-dev     && docker-php-ext-install pdo pdo_mysql pdo_pgsql pgsql mysqli

# Copy application files
COPY . /var/www/html/

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html     && chmod -R 755 /var/www/html

# Configure Apache for .htaccess
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Update Apache to listen on Railway's PORT
RUN sed -i 's/Listen 80/Listen ${PORT}/g' /etc/apache2/ports.conf     && sed -i 's/:80/:${PORT}/g' /etc/apache2/sites-available/000-default.conf

# Expose port (Railway uses this)
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]

