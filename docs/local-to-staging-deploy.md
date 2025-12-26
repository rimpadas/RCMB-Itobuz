
# Local commands
cd /Volumes/data/shared-projects/rcmb.in/rcmb

rsync -avzh --progress \
  --exclude '/wp-content/updraft/' \
  --exclude 'wp-content/plugins/updraftplus/' \
  --exclude 'w3tc-config/' \
  --exclude 'upgrade/' \
  --exclude '*.log' \
  /Volumes/data/shared-projects/rcmb.in/rcmb/wp-content \
  itobuz-hostinger-premium-1:/home/u654643334/domains/rcmb.wordpress-studio.io/public_html/

cd /Volumes/data/shared-projects/rcmb.in
docker compose exec -it apache bash 
cd /var/www/html/rcmb
wp db export db.sql --allow-root 
exit 
cd /Volumes/data/shared-projects/rcmb.in/rcmb

rsync -avzh --progress \
  /Volumes/data/shared-projects/rcmb.in/rcmb/db.sql \
  itobuz-hostinger-premium-1:/home/u654643334/domains/rcmb.wordpress-studio.io/public_html/


  # Remote commands
ssh itobuz-hostinger-premium-1  
cd /home/u654643334/domains/rcmb.wordpress-studio.io/public_html
  wp db import db.sql 
  rm -rf db.sql 

  wp option update home "http://rcmb.wordpress-studio.io"
  wp option update siteurl "http://rcmb.wordpress-studio.io"

  wp search-replace http://localhost:8099 https://rcmb.wordpress-studio.io
  wp search-replace http://192.168.68.140:8099/rcmb-kunal https://rcmb.wordpress-studio.io
  wp search-replace http://192.168.68.140:8099/rcmb-rimpa https://rcmb.wordpress-studio.io
  wp search-replace http://192.168.68.140:8099/rcmb-sujata https://rcmb.wordpress-studio.io
  wp search-replace http://192.168.68.140:8099/rcmb https://rcmb.wordpress-studio.io
  wp search-replace http://rcmb-local:8099/rcmb-kunal https://rcmb.wordpress-studio.io
  wp search-replace http://rcmb-local:8099 https://rcmb.wordpress-studio.io
  
