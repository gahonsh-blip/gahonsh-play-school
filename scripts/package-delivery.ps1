$ErrorActionPreference = 'Stop'

Add-Type -AssemblyName System.IO.Compression.FileSystem

$root = Split-Path -Parent $PSScriptRoot
$themeRoot = Join-Path $root 'website\wordpress-theme'
$themeZip = Join-Path $root 'website\gahonsh-play-school-theme.zip'
$projectZip = Join-Path $root 'GAHONSH-PRESCHOOL-COMPLETE-PROJECT.zip'
$compression = [System.IO.Compression.CompressionLevel]::Optimal

function New-Archive($destination, $sourceRoot, $prefix, $excludeProjectArchive) {
    if (Test-Path -LiteralPath $destination) {
        Remove-Item -LiteralPath $destination
    }

    $archive = [System.IO.Compression.ZipFile]::Open(
        $destination,
        [System.IO.Compression.ZipArchiveMode]::Create
    )
    try {
        Get-ChildItem -LiteralPath $sourceRoot -Recurse -File | ForEach-Object {
            $file = $_
            $relative = [IO.Path]::GetRelativePath($sourceRoot, $file.FullName)
            $normalized = $relative.Replace('\', '/')

            if (
                $normalized -match '(^|/)\.git(/|$)' -or
                $normalized -match '(^|/)__pycache__(/|$)' -or
                $normalized.EndsWith('.pyc', [StringComparison]::OrdinalIgnoreCase) -or
                $normalized.EndsWith('.jfif', [StringComparison]::OrdinalIgnoreCase) -or
                $normalized -match '(^|/)NCF[_ -]?for[_ -]?Foundational[_ -]?Stage.*\.pdf$' -or
                ($excludeProjectArchive -and $file.FullName -eq $projectZip)
            ) {
                return
            }

            $entryName = if ($prefix) { "$prefix/$normalized" } else { $normalized }
            [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
                $archive,
                $file.FullName,
                $entryName,
                $compression
            ) | Out-Null
        }
    } finally {
        $archive.Dispose()
    }
}

function Get-ArchiveEntries($archivePath) {
    $archive = [System.IO.Compression.ZipFile]::OpenRead($archivePath)
    try {
        return @($archive.Entries | ForEach-Object { $_.FullName })
    } finally {
        $archive.Dispose()
    }
}

New-Archive $themeZip $themeRoot 'gahonsh-play-school' $false
New-Archive $projectZip $root 'gahonsh-play-school' $true

$themeEntries = Get-ArchiveEntries $themeZip
foreach ($required in @(
    'gahonsh-play-school/style.css',
    'gahonsh-play-school/functions.php',
    'gahonsh-play-school/downloads/PARENT-ADMISSION-FORM.pdf',
    'gahonsh-play-school/downloads/GOVERNMENT-GUIDELINES-RESEARCH.pdf'
)) {
    if ($required -notin $themeEntries) {
        throw "Theme archive is missing $required"
    }
}

$projectEntries = Get-ArchiveEntries $projectZip
if ($projectEntries -match '\.jfif$|NCF[_ -]?for[_ -]?Foundational[_ -]?Stage.*\.pdf$') {
    throw 'The complete project ZIP contains an excluded reference image or full NCF document.'
}
if ('gahonsh-play-school/website/gahonsh-play-school-theme.zip' -notin $projectEntries) {
    throw 'The complete project ZIP is missing the installable theme archive.'
}

Get-Item -LiteralPath $themeZip, $projectZip |
    Select-Object FullName, Length
