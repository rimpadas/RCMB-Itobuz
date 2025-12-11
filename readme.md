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

wp core install  --url="http://localhost:8099" --title="Test WP" --admin_user="prosenjit@itobuz.com" --admin_password="oNeSIONewAtIonkIshlOmEsTeialFo" --admin_email="prosenjit@itobuz.com" --allow-root

wp plugin activate astra-addon ultimate-addons-for-gutenberg spectra-pro astra-pro-sites --allow-root
wp theme activate spectra-one --allow-root 




wp db drop --allow-root
wp db create --allow-root
```

## Docker image build and push 
docker build  .
docker buildx build --platform linux/amd64,linux/arm64 -t itobuz/wp-twig-pub:php-8.4 --push .

## Symlinks 
sudo ln -s /Volumes/data/shared-projects/rcmb.in/rcmb/wp-content/uploads /Volumes/data/shared-projects/rcmb.in/rcmb-sujata/wp-content/uploads


ln -s /var/www/html/rcmb/wp-content/uploads /var/www/html/rcmb-sujata/wp-content/uploads



```
# create group with a new unused GID
MAX=$(dscl . -list /Groups PrimaryGroupID | awk '{print $2}' | sort -n | tail -1)
GID=$((MAX+1))
sudo dscl . -create /Groups/rcmb
sudo dscl . -create /Groups/rcmb RealName "rcmb group"
sudo dscl . -create /Groups/rcmb PrimaryGroupID "$GID"

# add users to the group (adjust usernames)
sudo dscl . -append /Groups/rcmb GroupMembership itobuz kunal sujata

# flush cache and verify
sudo dscacheutil -flushcache
dscacheutil -q group -a name rcmb

# change group on uploads (use absolute path)
sudo chgrp -R rcmb /Volumes/data/shared-projects/rcmb.in/rcmb/wp-content/uploads

# optionally ensure group writable/readable
sudo chmod -R g+rwx /Volumes/data/shared-projects/rcmb.in/rcmb/wp-content/uploads

```

## Permission change for sub-users dir 
chmod -R g+rwX {path}