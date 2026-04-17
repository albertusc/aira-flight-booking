$ErrorActionPreference = "Stop"

$root = Split-Path -Parent $PSScriptRoot
Set-Location $root

$patterns = @(
  @{ Name = "PersonalNameHints"; Regex = "Albertus|Christian|Wahyu|Atmaja|alchris|albertus\.christian" },
  @{ Name = "NonExampleEmails"; Regex = "[A-Z0-9._%+-]+@(?!example\.invalid|example\.com|example\.org|example\.net)[A-Z0-9.-]+\.[A-Z]{2,}" },
  @{ Name = "IPv4"; Regex = "\b(?:\d{1,3}\.){3}\d{1,3}\b" }
)

$include = @("*.php", "*.css", "*.sql", "*.txt", "*.md", "*.json", "*.html", "*.js")
$excludeRegex = "\\node_modules\\|\\.git\\|\\public\\playground_assets\\"

$allFiles = Get-ChildItem -Recurse -File -Include $include | Where-Object {
  $_.FullName -notmatch $excludeRegex
}

if (-not $allFiles) {
  Write-Output "No files found to scan."
  exit 0
}

$hasFindings = $false

foreach ($pattern in $patterns) {
  $matches = Select-String -Path $allFiles.FullName -Pattern $pattern.Regex -AllMatches -CaseSensitive:$false
  if ($matches) {
    $hasFindings = $true
    Write-Output "`n[$($pattern.Name)]"
    foreach ($m in $matches) {
      Write-Output ("{0}:{1}: {2}" -f $m.Path.Replace($root + "\\", ""), $m.LineNumber, $m.Line.Trim())
    }
  }
}

if (-not $hasFindings) {
  Write-Output "No personal or sensitive identifier patterns found."
}
