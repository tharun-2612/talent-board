param(
    [switch]$NoDocker
)

$ErrorActionPreference = "Stop"
$Root = Split-Path -Parent $PSScriptRoot
Set-Location $Root

Write-Host "Talent Board setup" -ForegroundColor Cyan

if (-not (Test-Path ".env") -and (Test-Path ".env.example")) {
    Copy-Item ".env.example" ".env"
    Write-Host "Created .env from .env.example"
}

if (Get-Command composer -ErrorAction SilentlyContinue) {
    composer install
} else {
    Write-Warning "Composer is not installed. Install Composer to run PHP code quality tools."
}

if (Get-Command npm -ErrorAction SilentlyContinue) {
    npm install
} else {
    Write-Warning "Node.js/npm is not installed. Install Node.js to run npm scripts."
}

if (-not $NoDocker) {
    if (Get-Command docker -ErrorAction SilentlyContinue) {
        docker compose up
    } else {
        Write-Warning "Docker is not installed or not running. Use XAMPP/LocalWP or install Docker Desktop."
    }
}
