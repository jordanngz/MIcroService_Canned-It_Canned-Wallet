# Sanitize sensitive values and push clean branch
Set-Location "$PSScriptRoot\.."
Write-Host "Repo path: $(Get-Location)"
# fetch
git fetch origin
# create branch from origin/master if possible
try {
    git checkout -b feat/init-clean origin/master
} catch {
    git checkout -b feat/init-clean
}

$files = @('.env.example','SETUP_GUIDE.md','canned-wallet/.env.example','canned-wallet/SETUP_GUIDE.md')
$changed = $false
foreach ($f in $files) {
    if (Test-Path $f) {
        Write-Host "Sanitizing $f"
        (Get-Content $f) -replace 'GOOGLE_CLIENT_ID\s*=\s*.*','GOOGLE_CLIENT_ID=REDACTED_GOOGLE_CLIENT_ID' -replace 'GOOGLE_CLIENT_SECRET\s*=\s*.*','GOOGLE_CLIENT_SECRET=REDACTED_GOOGLE_CLIENT_SECRET' | Set-Content $f
        git add $f
        $changed = $true
    }
}

if ($changed) {
    git commit -m 'Sanitize Google OAuth client id/secret from example files'
} else {
    Write-Host 'No files changed, nothing to commit'
}

# push branch
git push -u origin feat/init-clean
Write-Host 'Done.'
