# WP Development

## Development Setup 
- Clone this repo 
- `docker compose up -d` run project with docker 
- `docker compose exec -it apache bash` - go to inside docker container 
- `cd /var/www/html` go to project path 



## WP CLI commands 
```
wp core download --allow-root
wp config create --dbname=testdb --dbuser=testuser --dbpass=testpassword --dbhost=db --dbprefix=wp_  --allow-root <<PHP
define( 'WP_DEBUG', true );
define( 'WP_MEMORY_LIMIT', '1000M' );
define('FS_METHOD', 'direct');
PHP

wp core install  --url="http://localhost:8089" --title="Test WP" --admin_user="prosenjit@itobuz.com" --admin_password="oNeSIONewAtIonkIshlOmEsTeialFo" --admin_email="prosenjit@itobuz.com" --allow-root

wp plugin activate astra-addon ultimate-addons-for-gutenberg spectra-pro astra-pro-sites --allow-root
wp theme activate spectra-one --allow-root 




wp db drop --allow-root
wp db create --allow-root
```

## Docker image build and push 
docker build  .
docker buildx build --platform linux/amd64,linux/arm64 -t itobuz/wp-twig-pub:php-8.4 --push .