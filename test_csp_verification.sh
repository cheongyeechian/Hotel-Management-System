#!/bin/bash

echo "=========================================="
echo "CSP Mitigation Verification"
echo "=========================================="
echo ""

echo "Test 1: Check if security_headers.php exists..."
if [ -f "includes/security_headers.php" ]; then
    echo "✓ security_headers.php found"
else
    echo "✗ security_headers.php NOT found"
fi
echo ""

echo "Test 2: Check if room_booking.php includes security headers..."
if grep -q "require_once.*security_headers.php" admin/room_booking.php; then
    echo "✓ room_booking.php includes security headers"
else
    echo "✗ room_booking.php does NOT include security headers"
fi

if grep -q "htmlspecialchars" admin/room_booking.php; then
    echo "✓ room_booking.php uses htmlspecialchars() for XSS protection"
else
    echo "✗ room_booking.php does NOT use htmlspecialchars()"
fi
echo ""

echo "Test 3: Check if index.php includes security headers..."
if grep -q "require_once.*security_headers.php" index.php; then
    echo "✓ index.php includes security headers"
else
    echo "✗ index.php does NOT include security headers"
fi
echo ""

echo "Test 4: Check if roombook.php includes security headers..."
if grep -q "require_once.*security_headers.php" admin/roombook.php; then
    echo "✓ roombook.php includes security headers"
else
    echo "✗ roombook.php does NOT include security headers"
fi
echo ""

echo "=========================================="
echo "Manual Testing Instructions:"
echo "=========================================="
echo ""
echo "1. Verify CSP Header:"
echo "   - Open: http://localhost:8080/Hotel-Management-System/admin/room_booking.php?search=test"
echo "   - Open DevTools (F12) → Network tab"
echo "   - Click on the request"
echo "   - Check Response Headers for 'Content-Security-Policy'"
echo "   - Expected: Header present ✓"
echo ""
echo "2. Test XSS Escaping:"
echo "   - Visit: http://localhost:8080/Hotel-Management-System/admin/room_booking.php?search=%3Cscript%3Ealert('XSS')%3C/script%3E"
echo "   - View page source"
echo "   - Search for 'script'"
echo "   - Expected: &lt;script&gt; (escaped, no alert popup) ✓"
echo ""
echo "3. Test External Script Blocking:"
echo "   - Open browser console (F12)"
echo "   - Visit page with external script attempt"
echo "   - Check console for CSP violation messages"
echo "   - Expected: CSP blocks external scripts ✓"
echo ""


