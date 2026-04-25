FROM php:8.1-apache

RUN apt-get update && apt-get install -y \
        libxml2-dev \
        iputils-ping \
        less \
        vim \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install mysqli pdo_mysql xml

COPY php.ini /usr/local/etc/php/conf.d/zzz-vulnlab.ini
COPY apache.conf /etc/apache2/conf-available/vulnlab.conf

RUN a2enconf vulnlab \
    && a2enmod rewrite headers \
    && echo "AddHandler application/x-httpd-php .phtml .php5 .php7 .phar" \
        > /etc/apache2/conf-available/vuln-handlers.conf \
    && a2enconf vuln-handlers

COPY src/ /var/www/html/

RUN mkdir -p /var/log/vulnlab /var/www/html/uploads/avatars /var/www/html/uploads/files \
    && chown -R www-data:www-data /var/www/html /var/log/vulnlab \
    && chmod -R 777 /var/www/html/uploads /var/log/vulnlab

# Create super_admin user inside container with the flag.
# Home dir is chmod 755 so that www-data (triggered via RCE) can traverse
# into it — otherwise useradd defaults to 700 and the CTF is unsolvable.
RUN useradd -m -s /bin/bash super_admin \
    && echo 'super_admin:SuperSecretPwd_Not_Used_By_App' | chpasswd \
    && echo 'flag{RCE_Pwn3d_Th3_V4lun_L4b_2026}' > /home/super_admin/super-secret.txt \
    && chown super_admin:super_admin /home/super_admin/super-secret.txt \
    && chmod 755 /home/super_admin \
    && chmod 644 /home/super_admin/super-secret.txt

EXPOSE 80
