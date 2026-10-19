# Downloads the third-party reference documents into docs\downloaded\.
# That folder is git-ignored: these are other people's documents, kept locally only.
# What each one is for: docs\downloaded.md.
#
# Usage:  powershell -ExecutionPolicy Bypass -File docs\download.ps1 [-Force]
#
# Files already present are skipped unless -Force is given.

param([switch]$Force)

$ErrorActionPreference = "Stop"
$Root = Join-Path $PSScriptRoot "downloaded"

$Fig    = "https://raw.githubusercontent.com/php-fig"
$Mdn    = "https://raw.githubusercontent.com/mdn/content/main/files/en-us/mdn/writing_guidelines/code_style_guide"
$Owasp  = "https://raw.githubusercontent.com/OWASP/CheatSheetSeries/master/cheatsheets"
$Rfc    = "https://www.rfc-editor.org/rfc"
$Sqlite = "https://www.sqlite.org"
$Php    = "https://www.php.net/manual/en"

# Folder under docs\downloaded\, file name, URL.
$Files = @(
    @("php-fig", "psr-1.md",           "$Fig/fig-standards/master/accepted/PSR-1-basic-coding-standard.md"),
    @("php-fig", "psr-12.md",          "$Fig/fig-standards/master/accepted/PSR-12-extended-coding-style-guide.md"),
    @("php-fig", "per-coding-style.md", "$Fig/per-coding-style/master/spec.md"),

    @("mdn", "javascript-style.md", "$Mdn/javascript/index.md"),
    @("mdn", "html-style.md",       "$Mdn/html/index.md"),
    @("mdn", "css-style.md",        "$Mdn/css/index.md"),

    @("owasp", "password-storage.md",     "$Owasp/Password_Storage_Cheat_Sheet.md"),
    @("owasp", "authentication.md",       "$Owasp/Authentication_Cheat_Sheet.md"),
    @("owasp", "session-management.md",   "$Owasp/Session_Management_Cheat_Sheet.md"),
    @("owasp", "jwt.md",                  "$Owasp/JSON_Web_Token_Cheat_Sheet.md"),
    @("owasp", "csrf-prevention.md",      "$Owasp/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.md"),
    @("owasp", "xss-prevention.md",       "$Owasp/Cross_Site_Scripting_Prevention_Cheat_Sheet.md"),
    @("owasp", "query-parameterization.md", "$Owasp/Query_Parameterization_Cheat_Sheet.md"),
    @("owasp", "input-validation.md",     "$Owasp/Input_Validation_Cheat_Sheet.md"),
    @("owasp", "error-handling.md",       "$Owasp/Error_Handling_Cheat_Sheet.md"),
    @("owasp", "logging.md",              "$Owasp/Logging_Cheat_Sheet.md"),
    @("owasp", "php-configuration.md",    "$Owasp/PHP_Configuration_Cheat_Sheet.md"),
    @("owasp", "multi-tenant-security.md", "$Owasp/Multi_Tenant_Security_Cheat_Sheet.md"),

    @("rfc", "rfc3339.txt", "$Rfc/rfc3339.txt"),
    @("rfc", "rfc4648.txt", "$Rfc/rfc4648.txt"),
    @("rfc", "rfc6265.txt", "$Rfc/rfc6265.txt"),
    @("rfc", "rfc7515.txt", "$Rfc/rfc7515.txt"),
    @("rfc", "rfc7519.txt", "$Rfc/rfc7519.txt"),
    @("rfc", "rfc8725.txt", "$Rfc/rfc8725.txt"),
    @("rfc", "rfc9110.txt", "$Rfc/rfc9110.txt"),

    @("sqlite", "datatype3.html",       "$Sqlite/datatype3.html"),
    @("sqlite", "lang_datefunc.html",   "$Sqlite/lang_datefunc.html"),
    @("sqlite", "lang_createtable.html", "$Sqlite/lang_createtable.html"),
    @("sqlite", "foreignkeys.html",     "$Sqlite/foreignkeys.html"),
    @("sqlite", "pragma.html",          "$Sqlite/pragma.html"),
    @("sqlite", "lang_upsert.html",     "$Sqlite/lang_upsert.html"),
    @("sqlite", "wal.html",             "$Sqlite/wal.html"),
    @("sqlite", "whentouse.html",       "$Sqlite/whentouse.html"),

    @("php", "pdo-prepared-statements.html", "$Php/pdo.prepared-statements.php"),
    @("php", "pdo-sqlite.html",              "$Php/ref.pdo-sqlite.php"),
    @("php", "pdo-construct.html",           "$Php/pdo.construct.php"),
    @("php", "password-hash.html",           "$Php/function.password-hash.php"),
    @("php", "password-verify.html",         "$Php/function.password-verify.php"),
    @("php", "hash-equals.html",             "$Php/function.hash-equals.php"),
    @("php", "hash-hmac.html",               "$Php/function.hash-hmac.php"),
    @("php", "random-bytes.html",            "$Php/function.random-bytes.php"),
    @("php", "setcookie.html",               "$Php/function.setcookie.php"),
    @("php", "parse-ini-file.html",          "$Php/function.parse-ini-file.php"),
    @("php", "type-declarations.html",       "$Php/language.types.declarations.php"),
    @("php", "built-in-web-server.html",     "$Php/features.commandline.webserver.php"),

    @("simple-css", "demo.html",  "https://raw.githubusercontent.com/kevquirk/simple.css/main/index.html"),
    @("simple-css", "simple.css", "https://raw.githubusercontent.com/kevquirk/simple.css/main/simple.css"),
    @("simple-css", "LICENSE",    "https://raw.githubusercontent.com/kevquirk/simple.css/main/LICENSE")
)

# Windows 10 and later ship curl.exe. It is used instead of Invoke-WebRequest because
# some of these sites refuse PowerShell's user agent.
function Download($url, $path) {
    & curl.exe --silent --show-error --fail --location --user-agent "curl/8.0" --output "$path.part" "$url"
    if ($LASTEXITCODE -ne 0) {
        if (Test-Path "$path.part") { Remove-Item "$path.part" }
        return $false
    }
    Move-Item -Force "$path.part" $path
    return $true
}

$failed = @()

foreach ($f in $Files) {
    $dir  = Join-Path $Root $f[0]
    $path = Join-Path $dir $f[1]
    New-Item -ItemType Directory -Force $dir | Out-Null

    if ((Test-Path $path) -and -not $Force) {
        Write-Host "have  $($f[0])\$($f[1])"
    } elseif (Download $f[2] $path) {
        Write-Host "got   $($f[0])\$($f[1])"
    } else {
        Write-Host "FAIL  $($f[0])\$($f[1])  $($f[2])"
        $failed += $f[2]
    }
}

if ($failed.Count -gt 0) {
    Write-Host ""
    Write-Host "$($failed.Count) download(s) failed. Run again later; files already here are kept."
    exit 1
}
