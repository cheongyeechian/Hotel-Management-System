#!/bin/bash

echo "=========================================="
echo "CSRF Mitigation Test Suite"
echo "=========================================="
echo ""

echo "Test 1: Check if CSRF library exists..."
if [ -f "includes/csrf.php" ]; then
    echo "✓ CSRF library found"
else
    echo "✗ CSRF library NOT found"
fi
echo ""

echo "Test 2: Check if roombook.php includes CSRF protection..."
if grep -q "require_once.*csrf.php" admin/roombook.php; then
    echo "✓ roombook.php includes CSRF library"
else
    echo "✗ roombook.php does NOT include CSRF library"
fi

if grep -q "validateCSRFToken" admin/roombook.php; then
    echo "✓ roombook.php validates CSRF tokens"
else
    echo "✗ roombook.php does NOT validate CSRF tokens"
fi

if grep -q "getCSRFField" admin/roombook.php; then
    echo "✓ roombook.php includes CSRF token field in form"
else
    echo "✗ roombook.php does NOT include CSRF token field"
fi
echo ""

echo "Test 3: Check database for recent bookings..."
echo "Last 3 bookings:"
mysql -u root -e "SELECT id, Name, Email, RoomType, stat FROM bluebirdhotel.roombook ORDER BY id DESC LIMIT 3;" 2>/dev/null
echo ""

echo "=========================================="
echo "Manual Testing Instructions:"
echo "=========================================="
echo ""
echo "1. Legitimate Submission:"
echo "   - Login as admin"
echo "   - Go to roombook.php"
echo "   - View page source, verify CSRF token is present"
echo "   - Submit form normally"
echo "   - Expected: Success ✓"
echo ""
echo "2. CSRF Attack (Should Fail):"
echo "   - Open test_csrf_mitigation.html"
echo "   - Click 'Execute CSRF Attack'"
echo "   - Expected: 'CSRF token validation failed' ✗"
echo ""
echo "3. Token Tampering:"
echo "   - Login as admin"
echo "   - Open roombook.php"
echo "   - View page source, copy CSRF token"
echo "   - Modify token value in browser DevTools"
echo "   - Submit form"
echo "   - Expected: 'CSRF token validation failed' ✗"
echo ""

