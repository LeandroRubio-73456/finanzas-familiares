$ErrorActionPreference = 'Stop'
$project = Split-Path -Parent $PSScriptRoot
$envFile = Join-Path $project '.env'
if (-not (Test-Path -LiteralPath $envFile)) {
    $key = [Convert]::ToBase64String([System.Security.Cryptography.RandomNumberGenerator]::GetBytes(32))
    Set-Content -LiteralPath $envFile -Value "APP_KEY=base64:$key" -Encoding ascii
}
Push-Location $project
try {
    docker compose up --build -d
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
    Write-Output 'CasaCuenta está disponible en http://localhost:8080'
} finally {
    Pop-Location
}
