# Use Laragon PHP in this PowerShell session (removes XAMPP php from PATH order)
$laragonRoot = 'D:\laragon'
$phpDir = Get-ChildItem -Path "$laragonRoot\bin\php" -Filter 'php-8.3*' -Directory -ErrorAction SilentlyContinue |
    Select-Object -First 1

if (-not $phpDir) {
    Write-Error "Laragon PHP 8.3 not found under $laragonRoot\bin\php"
    exit 1
}

$laragonBin = $phpDir.FullName
$pathWithoutXampp = ($env:Path -split ';' | Where-Object { $_ -and $_ -notmatch 'xampp' }) -join ';'
$env:Path = "$laragonBin;$pathWithoutXampp"

Write-Host "Laragon PHP active:" -ForegroundColor Cyan
& "$laragonBin\php.exe" -v
