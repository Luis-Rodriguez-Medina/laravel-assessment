param()

Write-Host "== Dreamers setup: scaffolding Laravel in 'server/' =="

$ErrorActionPreference = "Stop"

function Fail($msg) {
	Write-Host $msg -ForegroundColor Red
	exit 1
}

if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
	Fail "Composer not found. Install from https://getcomposer.org/ and re-run scripts/setup.ps1"
}

if (-not (Test-Path -Path "server")) {
	Write-Host "Scaffolding Laravel..."
	composer create-project laravel/laravel server | Write-Output
} else {
	Write-Host "Directory 'server' already exists. Skipping Laravel scaffold."
}

Write-Host "Installing Sanctum..."
Push-Location server
composer require laravel/sanctum | Write-Output

Write-Host "Sanctum installed. Remember to configure .env, run migrations and seed data."
Pop-Location

Write-Host "== Setup complete =="


