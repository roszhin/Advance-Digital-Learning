$dir = "C:\xampp\htdocs\Advanced-Digital-Learning"
Get-ChildItem -Path $dir -Recurse -Filter *.php | ForEach-Object {
    $content = Get-Content $_.FullName -Raw
    
    if ($_.DirectoryName -eq $dir -and $_.Name -eq "logout.php") {
        $content = $content -replace "require_once '\.\./config/session\.php';", "require_once __DIR__ . '/config/session.php';"
    }

    $content = $content -replace "require_once '\.\./config/session\.php';", "require_once __DIR__ . '/../config/session.php';"
    $content = $content -replace "require_once '\.\./config/database\.php';", "require_once __DIR__ . '/../config/database.php';"
    $content = $content -replace "require_once '\.\./config/mail\.php';", "require_once __DIR__ . '/../config/mail.php';"
    $content = $content -replace "require_once '\.\./includes/header\.php';", "require_once __DIR__ . '/../includes/header.php';"
    $content = $content -replace "require_once '\.\./includes/footer\.php';", "require_once __DIR__ . '/../includes/footer.php';"
    $content = $content -replace "require_once '\.\./includes/fpdf/fpdf\.php';", "require_once __DIR__ . '/../includes/fpdf/fpdf.php';"
    
    $content = $content -replace "require_once 'config/session\.php';", "require_once __DIR__ . '/config/session.php';"
    $content = $content -replace "require_once 'config/database\.php';", "require_once __DIR__ . '/config/database.php';"
    $content = $content -replace "require_once 'config/mail\.php';", "require_once __DIR__ . '/config/mail.php';"
    $content = $content -replace "require_once 'includes/header\.php';", "require_once __DIR__ . '/includes/header.php';"
    $content = $content -replace "require_once 'includes/footer\.php';", "require_once __DIR__ . '/includes/footer.php';"
    $content = $content -replace "require_once 'includes/sidebar\.php';", "require_once __DIR__ . '/includes/sidebar.php';"

    Set-Content -Path $_.FullName -Value $content -NoNewline
}
