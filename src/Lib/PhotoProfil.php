<?php

namespace App\Lib;

class PhotoProfil {

    public static function generer_couleur(): string {
        return $color = sprintf('#%06X', rand(0, 0xFFFFFF));
    }

    public static function generer(string $pseudo, string $color) {
        $size = 40;
        $initial = strtoupper($pseudo[0]);
        $svg = 
        <<<SVG
            <svg xmlns="http://www.w3.org/2000/svg" width="$size" height="$size" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="50" fill="$color" />
                <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="50">$initial</text>
            </svg>
        SVG;
        return "data:image/svg+xml;base64," . base64_encode($svg);
    }
}