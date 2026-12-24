<#
.SYNOPSIS
    Finds the next available document number in a dev docs directory.
.DESCRIPTION
    Scans the specified directory for existing numbered markdown files (XX. *.md)
    and returns the next available two-digit number.
.PARAMETER Path
    The directory path to scan. Can be a topic folder under dev/adr/, dev/proposals/, or dev/issues/.
.EXAMPLE
    .\find-next-number.ps1 -Path .\dev\adr\authentication\token_refresh\
    Returns: 02

    .\find-next-number.ps1 -Path .\dev\proposals\caching\
    Returns: 00 (if directory is empty or doesn't exist)
#>
param(
    [Parameter(Mandatory = $true)]
    [string]$Path
)

if (-not (Test-Path $Path)) {
    Write-Output "00"
    exit
}

$files = Get-ChildItem -Path $Path -Filter "*.md" |
    Where-Object { $_.Name -match '^\d{2}\.' } |
    Sort-Object Name

if ($files.Count -eq 0) {
    Write-Output "00"
    exit
}

$lastFile = $files | Select-Object -Last 1
$lastNumber = [int]($lastFile.Name.Substring(0, 2))
$nextNumber = ($lastNumber + 1).ToString("D2")

Write-Output $nextNumber
