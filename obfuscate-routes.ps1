
$ErrorActionPreference = 'Stop'

$file = ".\routes\web.php"
$backup = ".\routes\web.php.pre-obfuscation"

if (-not (Test-Path $file)) {
    throw "routes/web.php not found. Run from the project root."
}

$content = Get-Content $file -Raw

# Preserve the original file.
if (-not (Test-Path $backup)) {
    Copy-Item $file $backup
}

$map = [ordered]@{
    '/favicon.png' = '/m8q4v2x7'
    '/terms' = '/p6n3k9w2'
    '/privacy' = '/z4r8c2y6'

    '/products/{id}' = '/h7v2m9q4/{id}'
    '/products/{product}/toggle' = '/h7v2m9q4/{product}/c5x8n3r7'
    '/products/{product}' = '/h7v2m9q4/{product}'
    '/products' = '/h7v2m9q4'

    '/categories/{category}/toggle' = '/t3k7w9p2/{category}/v6m4x8q1'
    '/categories/{category}' = '/t3k7w9p2/{category}'
    '/categories' = '/t3k7w9p2'

    '/offers' = '/b9x3r7m2'
    '/about' = '/f4q8n2v6'

    '/auth/google/callback' = '/j7m3w9k2/d5p8x4r6'
    '/auth/google' = '/j7m3w9k2'

    '/forgot-password' = '/c8v2q6n4'
    '/reset-password/{token}' = '/w5r9k3x7/{token}'
    '/reset-password' = '/w5r9k3x7'

    '/email/verification-notification' = '/n4x7p2m9'
    '/email/verify/{id}/{hash}' = '/q6v3k8w2/{id}/{hash}'
    '/email/verify' = '/q6v3k8w2'

    '/profile/password' = '/y3m8r5v2/k7q4x9n6'
    '/profile' = '/y3m8r5v2'

    '/favorites/{product}' = '/d9w4p7k2/{product}'
    '/favorites' = '/d9w4p7k2'

    '/cart/items/{cartItem}' = '/n3v7q4m8/{cartItem}'
    '/cart/items' = '/n3v7q4m8'
    '/cart' = '/s6n2x8q5'

    '/checkout/coupon/validate' = '/a4v9m2r7/t6k3x8p5'
    '/checkout' = '/a4v9m2r7'

    '/orders/{order}/success' = '/e7q2w9n4/{order}/b5x8k3m6'
    '/orders/{order}/status' = '/e7q2w9n4/{order}/z6r3k8m5'
    '/orders/{order}' = '/e7q2w9n4/{order}'
    '/orders' = '/e7q2w9n4'

    '/logout' = '/u3k8p5v2'
    '/login' = '/g6r2x9m4'
    '/register' = '/l8v3q5n2'

    '/store-settings' = '/r4x7m2k9'

    '/inventory/{product}/adjust' = '/c3w8n5q2/{product}/v7m4x9p6'
    '/inventory/{product}' = '/c3w8n5q2/{product}'
    '/inventory' = '/c3w8n5q2'

    '/discounts/{discount}/toggle' = '/p7k2v9x4/{discount}/m5q8r3n6'
    '/discounts/{discount}' = '/p7k2v9x4/{discount}'
    '/discounts' = '/p7k2v9x4'

    '/customers/{customer}' = '/x5n9v2q7/{customer}'
    '/customers' = '/x5n9v2q7'

    '/coupons/{coupon}/toggle' = '/k4m8w2r6/{coupon}/t9x3q7n5'
    '/coupons/{coupon}' = '/k4m8w2r6/{coupon}'
    '/coupons' = '/k4m8w2r6'

    '/account/password' = '/v9q3n7x2/p4m8k6r5'
    '/account/logout' = '/v9q3n7x2/c7w2m9q4'
    '/account' = '/v9q3n7x2'
}

# Replace exact URI literals, longest first.
$updated = $content

foreach ($old in ($map.Keys | Sort-Object Length -Descending)) {
    $oldLiteral = "'" + $old + "'"
    $newLiteral = "'" + $map[$old] + "'"

    if (-not $updated.Contains($oldLiteral)) {
        throw "Route URI not found: $old. No changes were written."
    }

    $updated = $updated.Replace($oldLiteral, $newLiteral)
}

# Change the admin URL prefix.
$adminPrefix = "->prefix('admin')"

if (-not $updated.Contains($adminPrefix)) {
    throw "Admin prefix not found. No changes were written."
}

$updated = $updated.Replace(
    $adminPrefix,
    "->prefix('r8m3x7q2')"
)

# Write only after validation succeeds.
Set-Content -Path $file -Value $updated -Encoding utf8

Write-Host "Route URI replacements applied." -ForegroundColor Green
Write-Host "Backup: $backup" -ForegroundColor Yellow
