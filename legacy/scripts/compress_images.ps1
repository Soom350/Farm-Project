# PowerShell script to compress and resize large JPEG images in logo_slide_img and image folders
Add-Type -AssemblyName System.Drawing

function Compress-Image {
    param (
        [string]$Path,
        [int]$MaxWidth = 1920,
        [int]$MaxHeight = 1200,
        [long]$Quality = 80
    )

    if (-not (Test-Path $Path)) { return }

    try {
        $original = [System.Drawing.Image]::FromFile($Path)
        $origWidth = $original.Width
        $origHeight = $original.Height

        # Calculate scale ratio
        $ratioX = $MaxWidth / $origWidth
        $ratioY = $MaxHeight / $origHeight
        $ratio = [Math]::Min($ratioX, $ratioY)

        if ($ratio -ge 1.0 -and (Get-Item $Path).Length -lt 500000) {
            # Skip if already small and low size
            $original.Dispose()
            return
        }

        $newWidth = [int]($origWidth * [Math]::Min(1.0, $ratio))
        $newHeight = [int]($origHeight * [Math]::Min(1.0, $ratio))

        $bitmap = New-Object System.Drawing.Bitmap($newWidth, $newHeight)
        $graphics = [System.Drawing.Graphics]::FromImage($bitmap)
        $graphics.CompositingQuality = [System.Drawing.Drawing2D.CompositingQuality]::HighQuality
        $graphics.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
        $graphics.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic

        $graphics.DrawImage($original, 0, 0, $newWidth, $newHeight)
        $original.Dispose()

        # JPEG encoder setup
        $codec = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq "image/jpeg" }
        $encoderParams = New-Object System.Drawing.Imaging.EncoderParameters(1)
        $encoderParams.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, $Quality)

        $tempPath = "$Path.tmp.jpg"
        $bitmap.Save($tempPath, $codec, $encoderParams)
        $graphics.Dispose()
        $bitmap.Dispose()

        # Replace original file if temp file is smaller
        if (Test-Path $tempPath) {
            $oldSize = (Get-Item $Path).Length
            $newSize = (Get-Item $tempPath).Length
            if ($newSize -lt $oldSize) {
                Move-Item -Path $tempPath -Destination $Path -Force
                $savedPct = [Math]::Round((1 - ($newSize / $oldSize)) * 100, 1)
                Write-Host "Compressed $(Split-Path $Path -Leaf): $([Math]::Round($oldSize/1MB, 2))MB -> $([Math]::Round($newSize/1MB, 2))MB (-$savedPct%)"
            } else {
                Remove-Item $tempPath -Force
            }
        }
    } catch {
        Write-Host "Error processing ${Path}: $_"
    }
}

$folders = @(
    "c:\Sites\Farm-Project\logo_slide_img",
    "c:\Sites\Farm-Project\image"
)

foreach ($folder in $folders) {
    if (Test-Path $folder) {
        Get-ChildItem -Path $folder -Include *.jpg,*.jpeg,*.png -Recurse | ForEach-Object {
            Compress-Image -Path $_.FullName
        }
    }
}
