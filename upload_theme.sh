#!/bin/bash

# Check if password provided
if [ -z "$1" ]; then
    echo "Error: Password required"
    echo "Usage: ./upload_theme.sh YOUR_PASSWORD"
    exit 1
fi

# SFTP Configuration
HOST="sftp.sd6.gpaas.net"
USER="cea20f6a-38be-11ef-a811-00163e816020"
PASSWORD="$1"
REMOTE_PATH="/vhosts/willkolb.com/htdocs/wp-content/themes/will_wordpress_theme"
LOCAL_PATH="/Users/will/Documents/git/will_wordpress_theme"

echo "================================================"
echo "WordPress Theme SFTP Upload Script"
echo "================================================"
echo "Host: $HOST"
echo "User: $USER"
echo ""
echo "This will upload your theme files to the server."
echo ""

# Create SFTP batch commands
BATCH_FILE=$(mktemp)
cat > "$BATCH_FILE" << 'EOF'
# Navigate to the base directory
cd /vhosts/willkolb.com/htdocs

# Create theme directory if it doesn't exist
-mkdir wp-content
-mkdir wp-content/themes
-mkdir wp-content/themes/will_wordpress_theme
cd wp-content/themes/will_wordpress_theme

# Upload all theme files
put style.css
put index.php
put header.php
put footer.php
put functions.php
put single.php
put page.php
put sidebar.php
put script.js

# Exit
bye
EOF

echo "Connecting to server..."
sshpass -p "$PASSWORD" sftp -oBatchMode=no -b "$BATCH_FILE" "$USER@$HOST"

# Clean up
rm "$BATCH_FILE"

echo ""
echo "================================================"
echo "Upload complete!"
echo "================================================"
echo "Next steps:"
echo "1. Log in to your WordPress admin"
echo "2. Go to Appearance > Themes"
echo "3. Activate 'Will's Custom Theme'"
echo "================================================"
