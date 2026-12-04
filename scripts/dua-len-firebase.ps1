# Dua giao dien len Firebase Hosting; backend la ban Docker (du lieu gia) mo qua Cloudflare.
# Dung:  powershell -ExecutionPolicy Bypass -File .\scripts\dua-len-firebase.ps1 -Project <ma-du-an-firebase>
# Chay xong GIU may bat va Docker chay. Moi lan chay lai tao link backend moi va deploy lai.
param([Parameter(Mandatory = $true)][string]$Project)

$ErrorActionPreference = 'Stop'
$fe = Join-Path (Split-Path -Parent $PSScriptRoot) 'smart-scheduling'

$cf = (Get-Command cloudflared -ErrorAction SilentlyContinue).Source
if (-not $cf) { $cf = 'C:\Program Files (x86)\cloudflared\cloudflared.exe' }
if (-not (Test-Path $cf)) { throw 'Chua cai cloudflared.' }
if (-not (Get-Command firebase -ErrorAction SilentlyContinue)) { throw 'Chua cai Firebase CLI: npm install -g firebase-tools, roi firebase login' }
try { Invoke-WebRequest 'http://localhost:8080' -UseBasicParsing -TimeoutSec 5 | Out-Null }
catch { throw 'Ban Docker chua chay o cong 8080. Chay: docker compose up -d' }

Write-Host '1/3 Mo duong ham toi backend Docker (cong 8080)...'
$log = Join-Path $env:TEMP 'cf_firebase.log'
Remove-Item $log -ErrorAction SilentlyContinue
$tunnel = Start-Process -FilePath $cf -ArgumentList 'tunnel --url http://localhost:8080' -RedirectStandardError $log -WindowStyle Minimized -PassThru
$api = $null
foreach ($i in 1..60) {
    Start-Sleep -Milliseconds 750
    $m = Select-String -Path $log -Pattern 'https://[a-z0-9-]+\.trycloudflare\.com' -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($m) { $api = $m.Matches[0].Value; break }
}
if (-not $api) { Stop-Process -Id $tunnel.Id -ErrorAction SilentlyContinue; throw "Khong lay duoc link duong ham, xem $log" }
Write-Host "    Backend: $api"

Push-Location $fe
try {
    Write-Host '2/3 Build giao dien...'
    $env:VITE_API_URL = "$api/api"
    npm run build
    if ($LASTEXITCODE -ne 0) { throw 'Build loi.' }

    Write-Host '3/3 Deploy len Firebase Hosting...'
    firebase deploy --only hosting --project $Project
    if ($LASTEXITCODE -ne 0) { throw 'Deploy loi.' }
}
catch { Stop-Process -Id $tunnel.Id -ErrorAction SilentlyContinue; throw }
finally { Remove-Item Env:VITE_API_URL -ErrorAction SilentlyContinue; Pop-Location }

Write-Host ''
Write-Host "Web:  https://$Project.web.app"
Write-Host "Tat link backend khi xong:  Stop-Process -Id $($tunnel.Id)"
