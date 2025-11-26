param()

Write-Host "== Applying prepared Laravel code from 'laravel-src/' to 'server/' =="

$ErrorActionPreference = "Stop"

function Fail($msg) {
	Write-Host $msg -ForegroundColor Red
	exit 1
}

if (-not (Test-Path -Path "server")) {
	Fail "'server' directory not found. Run scripts/setup.ps1 first."
}

if (-not (Test-Path -Path "laravel-src")) {
	Fail "'laravel-src' directory not found."
}

Write-Host "Copying files..."
robocopy "laravel-src" "server" /E /NFL /NDL /NJH /NJS /NP | Out-Null

Write-Host "Done. Next steps:"
Write-Host "1) cd server"
Write-Host "2) Copy .env.example to .env and set DB credentials"
Write-Host "3) php artisan key:generate"
Write-Host "4) php artisan migrate --seed"
Write-Host "5) php artisan serve"


