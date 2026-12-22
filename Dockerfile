FROM mediawiki:1.46

# Extensions come from the release branch of the MediaWiki version above (1.46 -> REL1_46),
# so a new base image can never be built with the extensions of an older one.
RUN git clone --depth 1 --branch "REL$(echo "${MEDIAWIKI_MAJOR_VERSION:?}" | tr . _)" https://github.com/wikimedia/mediawiki-extensions-DarkMode.git /var/www/html/extensions/DarkMode
RUN chown -R www-data:www-data /var/www/html/extensions/DarkMode

# SyntaxHighlight_GeSHi (loaded in LocalSettings.php) is bundled with the MediaWiki image.

# Sign-in through authentik (OpenID Connect). It only switches on when WIKI_OIDC_* is set, see LocalSettings.php.
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
RUN rel="REL$(echo "${MEDIAWIKI_MAJOR_VERSION:?}" | tr . _)" \
 && git clone --depth 1 --branch "$rel" https://github.com/wikimedia/mediawiki-extensions-PluggableAuth.git /var/www/html/extensions/PluggableAuth \
 && git clone --depth 1 --branch "$rel" https://github.com/wikimedia/mediawiki-extensions-OpenIDConnect.git /var/www/html/extensions/OpenIDConnect \
 && cd /var/www/html/extensions/OpenIDConnect \
 && COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --prefer-source --no-interaction --no-progress --optimize-autoloader \
 && rm -rf /root/.composer /root/.cache \
 && chown -R www-data:www-data /var/www/html/extensions/PluggableAuth /var/www/html/extensions/OpenIDConnect

COPY LocalSettings.php /var/www/html/LocalSettings.php
COPY init.sh /init.sh
RUN chmod +x /init.sh
COPY setup_database.php /tmp/setup_database.php
COPY disable-web-error-output.ini /usr/local/etc/php/conf.d/zz-disable-web-error-output.ini
COPY upload-limits.ini /usr/local/etc/php/conf.d/upload-limits.ini

COPY assets/favicon.ico /var/www/html/resources/assets/favicon.ico
COPY assets/Cgw-logo-1.5x.png /var/www/html/resources/assets/Cgw-logo-1.5x.png
COPY assets/Cgw-logo-1x.png /var/www/html/resources/assets/Cgw-logo-1x.png
COPY assets/Cgw-logo-icon.png /var/www/html/resources/assets/Cgw-logo-icon.png

ENTRYPOINT ["/init.sh"]
CMD ["apache2-foreground"]
