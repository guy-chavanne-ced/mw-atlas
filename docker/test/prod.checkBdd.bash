#!/bin/bash

# Emplacement du fichier de journal
LOG_FILE="/hyp-prod/log/checkBdd.log"

# Informations de connexion    la base de donn  es
DB_HOST="mysqlflexibleserver-rcd-prod-hyperplanning-middleware.mysql.database.azure.com"
#DB_USER="middlewarehp_rec"
#DB_PASSWORD="1CEjtsgz;!,7og2pV2xbzTFB75"

DB_USER="mysqladmin"
DB_PASSWORD="H@Sh1CoR3!"

# Commande mysqladmin ping
mysqladmin ping -h $DB_HOST -u $DB_USER -p$DB_PASSWORD 2>/dev/null

# V  rifier le code de sortie de la commande
if [ $? -eq 0 ]; then
    # Connexion r  ussie
    echo "$(date '+%Y-%m-%d %H:%M:%S') - Connexion OK" >> $LOG_FILE
else
    # Connexion   chou  e
    echo "$(date '+%Y-%m-%d %H:%M:%S') - Connexion KO" >> $LOG_FILE
fi