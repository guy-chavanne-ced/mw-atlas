#!/bin/sh
service ssh start
service cron start

eval $(printenv | sed -n "s/^\([^=]\+\)=\(.*\)$/export \1=\2/p" | sed 's/"/\\\"/g' | sed '/=/s//="/' | sed 's/$/"/' >> /etc/profile)

#printenv | grep 'APP_ENV\|APP_FOLDER' > /app/.env
printenv | awk -F= '!/^_=/ {print $1 "=\"" $2 "\""}' > /app/.env

# Add custom hosts to Azure
echo 10.116.20.9 LISTSQLIGORREC.IGOR-LYON.LOC    >> /etc/hosts
echo 10.116.16.15 LISTSQLIGORPROD.IGOR-LYON.LOC   >> /etc/hosts

# Composer update
cd /app && composer install

## Clean cache
#rm -rf "/app/var/cache/$APP_ENV"
#cd /app && php bin/console cache:warmup --env=$APP_ENV

# Make symfony migration
cd /app && php bin/console doctrine:migrations:migrate -n
cd /app && php bin/console app:manageMw:sendStartupEmail
cd /app && php bin/console app:manageMw:crontabUpdate
cd /app && php bin/console app:manageMw:weekUpdate

cd /app && php bin/console lexik:jwt:generate-keypair

echo ''  >> /etc/motd
echo '#################################'  >> /etc/motd
printenv APP_ENV  >> /etc/motd
printenv APP_YEAR  >> /etc/motd
printenv AZURE_MYSQL_DBNAME  >> /etc/motd
echo '#################################'  >> /etc/motd
echo ''  >> /etc/motd

# logrotateconf
mkdir -p "$APP_FILEFOLDER_LOG/logHp"
touch "$APP_FILEFOLDER_LOG/logHp/logCourseDetail.log"
echo "$APP_FILEFOLDER_LOG/logHp/logCourseDetail.log {"        > /etc/logrotate.d/courseDetail.conf
echo '    su nobody nogroup'                                 >> /etc/logrotate.d/courseDetail.conf
echo '    daily'                                             >> /etc/logrotate.d/courseDetail.conf
echo '    missingok'                                         >> /etc/logrotate.d/courseDetail.conf
echo '    rotate 14'                                         >> /etc/logrotate.d/courseDetail.conf
echo '    compress'                                          >> /etc/logrotate.d/courseDetail.conf
echo '    dateext'                                           >> /etc/logrotate.d/courseDetail.conf
echo '    dateformat .%Y-%m-%d-%H%M%S'                       >> /etc/logrotate.d/courseDetail.conf
echo '    create 0640 root root'                             >> /etc/logrotate.d/courseDetail.conf
echo '}'                                                     >> /etc/logrotate.d/courseDetail.conf

php -S 0.0.0.0:80
#php -d memory_limit=-1 bin/console cache:warmup && \