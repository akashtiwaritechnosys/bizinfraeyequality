#!/bin/sh
echo "HI"
 
VAR_1=$(echo "SELECT soceity_accountname FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
 
accountname=$(echo "SELECT accountname FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
person_name=$(echo "SELECT soceity_person FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
phone=$(echo "SELECT phone FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
email=$(echo "SELECT email1 FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
aadhar_no=$(echo "SELECT aadhaar_no FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
soceity_name=$(echo "SELECT soceity_accountname FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
address=$(echo "SELECT address FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
city=$(echo "SELECT soc_city FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
district=$(echo "SELECT soc_district FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
state=$(echo "SELECT soc_state FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
pincode=$(echo "SELECT soc_pincode FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
baseurl=$(echo "SELECT soceity_baseurl FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)
password=$(echo "SELECT soceity_password FROM vtiger_account ORDER BY accountid DESC LIMIT 1" | mysql bizinfraeye_db -u root -pBelcome@123 -s)

#echo $VAR_1
#exit 1
mkdir "$VAR_1"
cp -r /data/html/bizinfraeyequality/project/bizinfraeye/* /data/html/bizinfraeyequality/"$VAR_1"/
 
chmod -R 777 /data/html/bizinfraeyequality/
 
mysql -u root -pBelcome@123 -e "create database $VAR_1; GRANT ALL PRIVILEGES ON $VAR_1.* TO new_db_user@localhost IDENTIFIED BY 'Belcome@123'"
 
 
mysql -u root -pBelcome@123 $VAR_1 < Infraeye_template_db.sql

# config.inc.php generation
cat > "/data/html/bizinfraeyequality/$VAR_1/config.inc.php" << EOF
<?php
version_compare(PHP_VERSION, '5.5.0') <= 0 ? error_reporting(E_WARNING & ~E_NOTICE & ~E_DEPRECATED & E_ERROR) : error_reporting(E_WARNING & ~E_NOTICE & ~E_DEPRECATED  & E_ERROR & ~E_STRICT);
include('vtigerversion.php');
ini_set('memory_limit','512M');
\$CALENDAR_DISPLAY = 'true';
\$USE_RTE = 'true';
\$HELPDESK_SUPPORT_EMAIL_ID = 'cchs_crm@outlook.com';
\$HELPDESK_SUPPORT_NAME = 'INFRA SUPPORT';
\$HELPDESK_SUPPORT_EMAIL_REPLY_ID = \$HELPDESK_SUPPORT_EMAIL_ID;
\$pincodeDatabaseName = '$VAR_1';
\$pincodeDatabaseUser = 'root';
\$pincodeDatabaseNamePassword = 'Belcome@123';
\$dbconfig['db_server'] = 'localhost';
\$dbconfig['db_port'] = ':3306';
\$dbconfig['db_username'] = 'root';
\$dbconfig['db_password'] = 'Belcome@123';
\$dbconfig['db_name'] = '$VAR_1';
\$dbconfig['db_type'] = 'mysqli';
\$dbconfig['db_status'] = 'true';
\$dbconfig['db_hostname'] = \$dbconfig['db_server'].\$dbconfig['db_port'];
\$dbconfig['log_sql'] = false;
\$dbconfigoption['persistent'] = true;
\$dbconfigoption['autofree'] = false;
\$dbconfigoption['debug'] = 0;
\$dbconfigoption['seqname_format'] = '%s_seq';
\$dbconfigoption['portability'] = 0;
\$dbconfigoption['ssl'] = false;
\$host_name = \$dbconfig['db_hostname'];
\$site_URL = 'https://api.bizinfratech.in/bizinfraeyequality/$VAR_1/';
\$site_URL_NonHttp = 'https://api.bizinfratech.in/bizinfraeyequality/$VAR_1/';
\$PORTAL_URL = \$site_URL.'customerportal';
\$root_directory = '/data/html/bizinfraeyequality/$VAR_1/';
\$cache_dir = 'cache/';
\$tmp_dir = 'cache/images/';
\$import_dir = 'cache/import/';
\$upload_dir = 'cache/upload/';
\$upload_maxsize = 3145728;
\$allow_exports = 'all';
\$upload_badext = array('php', 'php3', 'php4', 'php5', 'pl', 'cgi', 'py', 'asp', 'cfm', 'js', 'vbs', 'html', 'htm', 'exe', 'bin', 'bat', 'sh', 'dll', 'phps', 'phtml', 'xhtml', 'rb', 'msi', 'jsp', 'shtml', 'sth', 'shtm');
\$list_max_entries_per_page = '10';
\$history_max_viewed = '5';
\$default_action = 'index';
\$default_theme = 'softed';
\$default_user_name = '';
\$default_password = '';
\$create_default_user = false;
\$currency_name = 'India, Rupees';
\$default_charset = 'UTF-8';
\$default_language = 'en_us';
\$display_empty_home_blocks = false;
\$disable_stats_tracking = false;
\$application_unique_key = 'cc7ec50939910345c769fbf0a10e39dc';
\$listview_max_textlength = '100';
\$php_max_execution_time = 0;
\$default_timezone = 'UTC';
if(isset(\$default_timezone) && function_exists('date_default_timezone_set')) {
    @date_default_timezone_set(\$default_timezone);
}
\$default_layout = 'v7';
include_once 'config.security.php';
\$currentAppVersion = '1.0.1';
\$minRequiredVersion = '1.0.2';
?>
EOF
 
cat >/data/html/bizinfraeyequality/$VAR_1/modules/Mobile/v1/.htaccess <<EOF
RewriteEngine On
RewriteBase /bizinfraeyequality/$VAR_1/modules/Mobile/v1
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ api.php?path=$1 [NC,L,QSA]
 
EOF

 
# API_URL="https://api.bizinfratech.in/bizinfraeyequality/$VAR_1/CreateSuperAdmin.php?badge_no=$badge_no&person_name=$person_name&phone=$phone&email=$email&password=$phone&confirm_password=$phone&userid=1"
# # mysql -u root -pBelcome@123 -e "USE $VAR_1;"  
# RESPONSE=$(curl --location --request POST "$API_URL")

# Generate secure token
TOKEN=$(openssl rand -hex 64)
TOKEN_FILE="/data/html/bizinfraeyequality/$VAR_1/token.key"
echo "$TOKEN" > "$TOKEN_FILE"
chmod 600 "$TOKEN_FILE"
chown www-data:www-data "$TOKEN_FILE"


# Set proper permissions
chmod -R 777 "/data/html/bizinfraeyequality/$VAR_1"
chmod 600 "/data/html/bizinfraeyequality/$VAR_1/token.key"

# Clean the variables with correct character ranges
EMAIL=$(echo "$email" | tr -cd 'a-zA-Z0-9@._-')
PERSON_NAME=$(echo "$person_name" | tr -cd 'a-zA-Z0-9 ._-')
PHONE=$(echo "$phone" | tr -cd '0-9')
AADHAR_NO=$(echo "$aadhar_no" | tr -cd '0-9')
SOCIETY_NAME=$(echo "$soceity_name" | tr -cd 'a-zA-Z0-9 ._-')
ADDRESS=$(echo "$address" | tr -cd 'a-zA-Z0-9 ,./_()-')
PINCODE=$(echo "$pincode" | tr -cd '0-9')
CITY=$(echo "$city" | tr -cd 'a-zA-Z0-9 ._-')
STATE=$(echo "$state" | tr -cd 'a-zA-Z0-9 ._-')
DISTRICT=$(echo "$district" | tr -cd 'a-zA-Z0-9 ._-')
ACCOUNTNAME=$(echo "$accountname" | tr -cd 'a-zA-Z0-9 ._-')

echo "Debug: Cleaned Address value: '$ADDRESS'"

# API URL with cleaned parameters
RESPONSE=$(curl -sS --location \
  --data-urlencode "badge_no=$EMAIL" \
  --data-urlencode "person_name=$PERSON_NAME" \
  --data-urlencode "phone=$PHONE" \
  --data-urlencode "email=$EMAIL" \
  --data-urlencode "aadhar_no=$aadhar_no" \
  --data-urlencode "soceity_name=$SOCIETY_NAME" \
  --data-urlencode "password=$PHONE" \
  --data-urlencode "confirm_password=$PHONE" \
  --data-urlencode "accountname=$ACCOUNTNAME" \
  --data-urlencode "address=$ADDRESS" \
  --data-urlencode "pincode=$PINCODE" \
  --data-urlencode "city=$CITY" \
  --data-urlencode "state=$STATE" \
  --data-urlencode "district=$DISTRICT" \
  --header "Authorization: Bearer $TOKEN" \
  "https://api.bizinfratech.in/bizinfraeyequality/$VAR_1/CreateSuperAdmin.php")

# Check curl exit status
if [ $? -eq 0 ]; then
    echo "API Response: $RESPONSE"
    # Check if response contains an error message
    if echo "$RESPONSE" | grep -qi "error"; then
        echo "Error in API response"
        exit 1
    fi
else
    echo "Error: API call failed"
    exit 1
fi

# Email configuration
SUPPORT_EMAIL="INFRA SUPPORT <cchs_crm@outlook.com>" 
SUBJECT="New CRM Instance Created: $VAR_1"
BASE_URL="https://api.bizinfratech.in/bizinfraeyequality/$VAR_1/"
USERNAME="$email"  # Using the email variable from your existing script
PASSWORD="$phone"  # Using the phone variable as password from your existing script

# Create email content
EMAIL_CONTENT="Dear $person_name,

Your new CRM instance has been created successfully. Here are your login details:

Soceity Code: $VAR_1
Base URL: $BASE_URL
Username: $USERNAME
Password: $PASSWORD

Please change your password after your first login for security purposes.

For any assistance, please contact our support team.

Best regards,
BIZINFRA Support Team"

# Send email using sendmail
echo "Subject: $SUBJECT
From: $SUPPORT_EMAIL
To: $email
Content-Type: text/plain; charset=UTF-8

$EMAIL_CONTENT" | /usr/sbin/sendmail -t -i

# Log the email sending
echo "[$(date)] - Email sent to $email for instance $VAR_1" >> /var/log/crm_setup.log

# Check if sendmail was successful
if [ $? -eq 0 ]; then
    echo "Email notification sent successfully!"
else
    echo "Error: Failed to send email notification"
    exit 1
fi

 
echo "Society setup completed successfully!"


