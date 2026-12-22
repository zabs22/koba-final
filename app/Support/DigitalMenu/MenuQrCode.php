<?php

namespace App\Support\DigitalMenu;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * The QR codes on the tables: each only ever holds a permanent public URL (the
 * location picker, or one branch's menu), so it stays valid whatever happens to
 * the items, prices or categories.
 * (bacon/bacon-qr-code, installed by Jetstream. PNG is drawn from this SVG in the browser.)
 */
final class MenuQrCode
{
    /** The general code's address: the location picker. */
    public static function url(): string
    {
        return route('qr-menu');
    }

    /** A branch code's address: that branch's menu, directly. */
    public static function branchUrl(string $branch): string
    {
        return route('qr-menu.branch', $branch);
    }

    /** True when the code would point at this computer rather than the live website. */
    public static function isLocal(?string $url = null): bool
    {
        $host = parse_url($url ?? self::url(), PHP_URL_HOST);

        return in_array($host, ['localhost', '127.0.0.1', '::1'], true) || str_ends_with((string) $host, '.test');
    }

    /** Standalone SVG document, black on white, with a quiet zone (for download). */
    public static function svgDocument(?string $url = null, int $size = 1024): string
    {
        // High error correction: the printed code survives a smudge or a fold.
        $writer = new Writer(new ImageRenderer(new RendererStyle($size, 4), new SvgImageBackEnd));

        return $writer->writeString($url ?? self::url(), 'utf-8', ErrorCorrectionLevel::Q());
    }

    /** Inline SVG that scales to its container. */
    public static function svg(?string $url = null): string
    {
        $svg = self::svgDocument($url, 512);
        $svg = substr($svg, strpos($svg, '<svg'));

        return preg_replace('/ width="\d+" height="\d+"/', ' width="100%" height="100%" role="img" aria-label="QR code for the menu"', $svg, 1);
    }
}
