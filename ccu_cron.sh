#!/bin/bash

CONFIG_FILE="/var/www/nfs/ca747afc-248a-4724-a40d-3fbc96801a79-moodle-pvc-pvc-ff43366e-0e90-4b9d-896d-b86c876e97ac/moodle/config.php"

# check file exist 
if [[ ! -f "$CONFIG_FILE" ]]; then
    echo "File $CONFIG_FILE không tồn tại!"
    exit 1
fi

#get dbhost, dbname, dbuser, dbpass
read -r DBHOST DBNAME DBUSER DBPASS < <(php -r "define('CLI_SCRIPT', true); include '$CONFIG_FILE'; echo isset(\$CFG->dbhost) ? \$CFG->dbhost : ''; echo ' '; echo isset(\$CFG->dbname) ? \$CFG->dbname : ''; echo ' '; echo isset(\$CFG->dbuser) ? \$CFG->dbuser : ''; echo ' '; echo isset(\$CFG->dbpass) ? \$CFG->dbpass : '';" 2>/dev/null)
echo $DBHOST
# validate
if [[ -z "$DBHOST" || -z "$DBNAME" || -z "$DBUSER" || -z "$DBPASS" ]]; then
    echo "invalid config.php"
    exit 1
fi

#query
QUERY_RESULT=$(mysql -h "$DBHOST" -u "$DBUSER" -p"$DBPASS" -D "$DBNAME" -se "SELECT count(*) FROM ${DBNAME}.mdl_user WHERE lastaccess > UNIX_TIMESTAMP() - 900;")
echo "SELECT count(*) FROM ${DBNAME}.mdl_user WHERE lastaccess > UNIX_TIMESTAMP() - 900;"
if [[ -n "$QUERY_RESULT" ]]; then
    echo "ccu: $QUERY_RESULT"
else
    echo "co loi xay ra."
    exit 1
fi

VICTORIAMETRIC_URL="http://lms:bG1nLXByb2R1Y3QK@10.26.157.125:10031/write?db=lms"
MEASUREMENT_NAME="lmsccu"
TAG_KEY="dbname"
TAG_VALUE="$DBNAME"
FIELD_KEY="online_user"
FIELD_VALUE="$QUERY_RESULT"

METRICS="${MEASUREMENT_NAME},${TAG_KEY}=atoha ${FIELD_KEY}=${FIELD_VALUE}"
echo $METRICS
curl -X POST "$VICTORIAMETRIC_URL" --data-binary "$METRICS" -H "Content-Type: application/octet-stream"
echo $METRICS



#METRICS2="${MEASUREMENT_NAME},${TAG_KEY}=ded90808_4191_4420_ac8d_982670b010c1 ${FIELD_KEY}=${FIELD_VALUE}"
#curl -X POST "$VICTORIAMETRIC_URL" --data-binary "$METRICS2" -H "Content-Type: application/octet-stream"
#echo $METRICS2

echo "ok"
