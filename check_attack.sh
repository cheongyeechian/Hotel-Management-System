#!/bin/bash

echo "=== Checking for CSRF Attack in Database ==="
echo ""
echo "Last booking entry:"
mysql -u root -e "SELECT * FROM bluebirdhotel.roombook ORDER BY id DESC LIMIT 1;" 2>/dev/null

echo ""
echo "All recent bookings (last 5):"
mysql -u root -e "SELECT id, Name, Email, Country, RoomType, cin, cout, stat FROM bluebirdhotel.roombook ORDER BY id DESC LIMIT 5;" 2>/dev/null

