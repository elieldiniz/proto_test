#!/bin/bash
set -e

mysql -u root -p"$MYSQL_ROOT_PASSWORD" <<-EOSQL
    GRANT ALL PRIVILEGES ON *.* TO 'sail'@'%' WITH GRANT OPTION;
    FLUSH PRIVILEGES;
EOSQL