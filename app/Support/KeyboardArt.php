<?php

namespace App\Support;

/**
 * Sinh anh minh hoa ban phim co dang SVG theo mau vo, mau keycap va layout.
 * Dung lam anh mac dinh khi san pham chua duoc upload anh that.
 */
class KeyboardArt
{
    private const U = 40;      // kich thuoc 1 phim (px)

    private const GAP = 4;     // khoang cach giua cac phim

    private const PAD = 22;    // vien vo ban phim

    public const ACCENTS = ['#ff4d8d', '#7c5cff', '#00c2d1', '#ffb020', '#2ee59d', '#ff7a45'];

    /** So do layout: moi hang la danh sach do rong phim (don vi u), so am = khoang trong. */
    private static function rows(string $layout): array
    {
        $r = fn (int $n) => array_fill(0, $n, 1);

        $main60 = [
            [...$r(13), 2],
            [1.5, ...$r(12), 1.5],
            [1.75, ...$r(11), 2.25],
            [2.25, ...$r(10), 2.75],
            [1.25, 1.25, 1.25, 6.25, 1.25, 1.25, 1.25, 1.25],
        ];
        $main65 = [
            [...$r(13), 2, 1],
            [1.5, ...$r(12), 1.5, 1],
            [1.75, ...$r(11), 2.25, 1],
            [2.25, ...$r(10), 1.75, 1, 1],
            [1.25, 1.25, 1.25, 6.25, 1, 1, 1, 1, 1, 1],
        ];
        $fTkl = [1, -1, 1, 1, 1, 1, -0.5, 1, 1, 1, 1, -0.5, 1, 1, 1, 1, -0.25, 1, 1, 1];
        $nav = [[-0.25, 1, 1, 1], [-0.25, 1, 1, 1], [-3.25], [-1.25, 1, -1], [-0.25, 1, 1, 1]];

        return match ($layout) {
            '60%' => $main60,
            '65%', '68%' => $main65,
            '75%' => [$r(16), 'gap', ...$main65],
            'TKL' => [$fTkl, 'gap', ...array_map(fn ($row, $i) => [...$row, ...$nav[$i]], $main60, array_keys($main60))],
            default => [ // Fullsize
                [...$fTkl, -4.25],
                'gap',
                ...array_map(fn ($row, $i) => [...$row, ...$nav[$i], -0.25, 1, 1, 1, 1], $main60, array_keys($main60)),
            ],
        };
    }

    public static function svg(string $caseHex, string $keyHex, string $layout, ?string $accentHex = null, bool $standalone = true): string
    {
        $accent = $accentHex ?: self::ACCENTS[crc32($caseHex.$keyHex) % count(self::ACCENTS)];
        $rows = self::rows($layout);

        $unitsW = max(array_map(fn ($row) => is_array($row) ? array_sum(array_map('abs', $row)) : 0, $rows));
        $width = (int) round($unitsW * self::U + self::PAD * 2);
        $rowCount = count(array_filter($rows, 'is_array'));
        $gapRows = count($rows) - $rowCount;
        $height = (int) round($rowCount * self::U + $gapRows * self::U * 0.3 + self::PAD * 2);

        $caseLight = self::shade($caseHex, 0.18);
        $caseDark = self::shade($caseHex, -0.25);
        $keyLight = self::shade($keyHex, 0.12);
        $keyDark = self::shade($keyHex, -0.22);
        $accentDark = self::shade($accent, -0.25);
        $uid = 'k'.substr(md5($caseHex.$keyHex.$layout.$accent), 0, 6);

        $keys = '';
        $y = self::PAD;
        $rowIndex = 0;
        $totalRows = $rowCount;
        foreach ($rows as $row) {
            if ($row === 'gap') {
                $y += self::U * 0.3;

                continue;
            }
            $x = self::PAD;
            foreach ($row as $i => $w) {
                $pw = abs($w) * self::U;
                if ($w > 0) {
                    $isAccent = ($rowIndex === 0 && $i === 0)                    // Esc
                        || ($w >= 2 && $w <= 2.3 && $rowIndex === $totalRows - 3) // Enter
                        || ($w >= 6);                                            // Space
                    $fill = $isAccent ? $accent : $keyHex;
                    $top = $isAccent ? self::shade($accent, 0.15) : $keyLight;
                    $side = $isAccent ? $accentDark : $keyDark;
                    $kx = round($x + self::GAP / 2, 1);
                    $ky = round($y + self::GAP / 2, 1);
                    $kw = round($pw - self::GAP, 1);
                    $kh = self::U - self::GAP;
                    $keys .= "<rect x=\"$kx\" y=\"$ky\" width=\"$kw\" height=\"$kh\" rx=\"6\" fill=\"$side\"/>";
                    $keys .= '<rect x="'.($kx + 3).'" y="'.($ky + 2).'" width="'.($kw - 6).'" height="'.($kh - 9).'" rx="5" fill="'.$top.'"/>';
                }
                $x += $pw;
            }
            $y += self::U;
            $rowIndex++;
        }

        $svgOpen = $standalone
            ? '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$width.' '.($height + 24).'" width="'.$width.'" height="'.($height + 24).'">'
            : '<svg viewBox="0 0 '.$width.' '.($height + 24).'">';

        return $svgOpen
            .'<defs>'
            ."<linearGradient id=\"{$uid}c\" x1=\"0\" y1=\"0\" x2=\"0\" y2=\"1\"><stop offset=\"0\" stop-color=\"$caseLight\"/><stop offset=\"1\" stop-color=\"$caseDark\"/></linearGradient>"
            ."<filter id=\"{$uid}s\" x=\"-10%\" y=\"-10%\" width=\"120%\" height=\"140%\"><feGaussianBlur stdDeviation=\"9\"/></filter>"
            .'</defs>'
            .'<ellipse cx="'.($width / 2).'" cy="'.($height + 6).'" rx="'.($width * 0.46).'" ry="12" fill="#000" opacity=".22" filter="url(#'.$uid.'s)"/>'
            ."<rect x=\"0\" y=\"0\" width=\"$width\" height=\"$height\" rx=\"22\" fill=\"url(#{$uid}c)\"/>"
            .'<rect x="6" y="6" width="'.($width - 12).'" height="'.($height - 12).'" rx="17" fill="'.$caseDark.'" opacity=".55"/>'
            .$keys
            .'</svg>';
    }

    /** Anh banner 1600x600: nen gradient, hoa tiet va ban phim nghieng ben phai. */
    public static function banner(string $from, string $to, string $caseHex, string $keyHex, string $layout, string $accent): string
    {
        $kb = self::svg($caseHex, $keyHex, $layout, $accent, false);
        $kb = preg_replace('/^<svg /', '<svg x="0" y="0" width="780" height="330" ', $kb);
        $dots = '';
        for ($i = 0; $i < 9; $i++) {
            for ($j = 0; $j < 5; $j++) {
                $dots .= '<circle cx="'.(70 + $i * 26).'" cy="'.(430 + $j * 26).'" r="3" fill="#fff" opacity=".35"/>';
            }
        }
        $caps = '';
        foreach ([[1380, 70, 18, $accent], [800, 470, -14, $keyHex], [1500, 470, 10, '#ffffff'], [880, 60, -22, $accent]] as [$cx, $cy, $rot, $c]) {
            $caps .= "<g transform=\"translate($cx $cy) rotate($rot)\"><rect x=\"-34\" y=\"-34\" width=\"68\" height=\"68\" rx=\"14\" fill=\"".self::shade($c, -0.25)."\"/><rect x=\"-28\" y=\"-31\" width=\"56\" height=\"52\" rx=\"11\" fill=\"$c\"/></g>";
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 600" width="1600" height="600" preserveAspectRatio="xMidYMid slice">'
            .'<defs><linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">'
            ."<stop offset=\"0\" stop-color=\"$from\"/><stop offset=\"1\" stop-color=\"$to\"/></linearGradient>"
            .'<radialGradient id="glow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#fff" stop-opacity=".55"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient></defs>'
            .'<rect width="1600" height="600" fill="url(#bg)"/>'
            .'<circle cx="1180" cy="300" r="330" fill="url(#glow)"/>'
            .'<circle cx="1520" cy="-40" r="210" fill="#fff" opacity=".10"/>'
            .'<circle cx="640" cy="640" r="180" fill="#fff" opacity=".08"/>'
            .'<path d="M0 520 C 300 470 520 600 820 560 S 1300 460 1600 540 L1600 600 L0 600Z" fill="#fff" opacity=".10"/>'
            .$dots
            .$caps
            .'<g transform="translate(1150 300) rotate(-8) translate(-390 -165)">'.$kb.'</g>'
            .'</svg>';
    }

    /** Lam sang (amount > 0) hoac toi (amount < 0) mot ma mau hex. */
    public static function shade(string $hex, float $amount): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $out = '#';
        foreach (str_split($hex, 2) as $part) {
            $c = hexdec($part);
            $c = $amount >= 0 ? $c + (255 - $c) * $amount : $c * (1 + $amount);
            $out .= str_pad(dechex((int) max(0, min(255, round($c)))), 2, '0', STR_PAD_LEFT);
        }

        return $out;
    }
}
