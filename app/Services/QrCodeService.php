<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use RuntimeException;

class QrCodeService
{
    private const SIZE = 1024;

    private const MARGIN = 4;

    private const LOGO_RATIO = 0.18;

    private const PLATE_RATIO = 0.22;

    public function svg(string $content): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle(self::SIZE, self::MARGIN),
            new SvgImageBackEnd
        );

        $svg = (new Writer($renderer))->writeString(
            $content,
            ecLevel: ErrorCorrectionLevel::H()
        );

        $logo = base64_encode($this->logoBytes());
        $plateSize = (int) round(self::SIZE * self::PLATE_RATIO);
        $logoSize = (int) round(self::SIZE * self::LOGO_RATIO);
        $platePosition = (self::SIZE - $plateSize) / 2;
        $logoPosition = (self::SIZE - $logoSize) / 2;
        $overlay = sprintf(
            '<rect x="%1$.1f" y="%1$.1f" width="%2$d" height="%2$d" rx="24" fill="#ffffff"/><image x="%3$.1f" y="%3$.1f" width="%4$d" height="%4$d" preserveAspectRatio="xMidYMid meet" href="data:image/png;base64,%5$s"/>',
            $platePosition,
            $plateSize,
            $logoPosition,
            $logoSize,
            $logo
        );

        return str_replace('</svg>', $overlay.'</svg>', $svg);
    }

    public function png(string $content): string
    {
        $qr = (new Writer(new GDLibRenderer(self::SIZE, self::MARGIN)))->writeString(
            $content,
            ecLevel: ErrorCorrectionLevel::H()
        );

        $canvas = imagecreatefromstring($qr);
        $logo = imagecreatefromstring($this->logoBytes());

        if (! $canvas || ! $logo) {
            throw new RuntimeException('Unable to render the QR code image.');
        }

        $plateSize = (int) round(self::SIZE * self::PLATE_RATIO);
        $logoBox = (int) round(self::SIZE * self::LOGO_RATIO);
        $platePosition = (int) round((self::SIZE - $plateSize) / 2);
        $sourceWidth = imagesx($logo);
        $sourceHeight = imagesy($logo);
        $scale = min($logoBox / $sourceWidth, $logoBox / $sourceHeight);
        $logoWidth = (int) round($sourceWidth * $scale);
        $logoHeight = (int) round($sourceHeight * $scale);
        $logoX = (int) round((self::SIZE - $logoWidth) / 2);
        $logoY = (int) round((self::SIZE - $logoHeight) / 2);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle(
            $canvas,
            $platePosition,
            $platePosition,
            $platePosition + $plateSize,
            $platePosition + $plateSize,
            $white
        );

        imagealphablending($canvas, true);
        imagecopyresampled(
            $canvas,
            $logo,
            $logoX,
            $logoY,
            0,
            0,
            $logoWidth,
            $logoHeight,
            $sourceWidth,
            $sourceHeight
        );

        ob_start();
        imagepng($canvas, null, 9);
        $png = ob_get_clean();
        imagedestroy($logo);
        imagedestroy($canvas);

        if ($png === false) {
            throw new RuntimeException('Unable to encode the QR code image.');
        }

        return $png;
    }

    private function logoBytes(): string
    {
        $path = public_path('assets/images/logo.png');
        $logo = is_file($path) ? file_get_contents($path) : false;

        if ($logo === false) {
            throw new RuntimeException('The Mal Bali Galeria logo is unavailable.');
        }

        return $logo;
    }
}
