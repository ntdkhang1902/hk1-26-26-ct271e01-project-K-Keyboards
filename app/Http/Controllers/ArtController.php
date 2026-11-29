<?php

namespace App\Http\Controllers;

use App\Models\KeyboardVariant;
use App\Support\KeyboardArt;
use Illuminate\Http\Request;

/** Anh minh hoa SVG cho phien ban chua co anh that. */
class ArtController extends Controller
{
    public function variant(Request $request, KeyboardVariant $variant)
    {
        $svg = KeyboardArt::svg($variant->color_hex, $variant->keycap_hex, $variant->layout);

        $response = response($svg, 200, ['Content-Type' => 'image/svg+xml'])
            ->setPublic()
            ->setMaxAge(604800)
            ->setEtag(md5($svg));
        $response->isNotModified($request);

        return $response;
    }
}
