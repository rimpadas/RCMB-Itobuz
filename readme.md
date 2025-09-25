# WP Development


## WP CLI commands 
```
wp core download --allow-root
wp config create --dbname=testdb --dbuser=testuser --dbpass=testpassword --dbhost=db --dbprefix=wp_  --allow-root <<PHP
define( 'WP_DEBUG', true );
define( 'WP_MEMORY_LIMIT', '1000M' );
define('FS_METHOD', 'direct');
PHP

wp core install  --url="http://localhost:8089" --title="Your Blog Title" --admin_user="you@example.com" --admin_password="admin" --admin_email="you@example.com" --allow-root

wp plugin activate astra-addon ultimate-addons-for-gutenberg spectra-pro astra-pro-sites --allow-root
wp theme activate spectra-one --allow-root 




wp db drop --allow-root
wp db create --allow-root


## Docker image build and push 
docker build  .
docker buildx build --platform linux/amd64,linux/arm64 -t itobuz/wp-twig-pub:php-8.4 --push .