<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->withHead(
    title: "Le Bal des Pilotes - Le Gala des 30 ans de l'AGEPAC",
    description: "Le Bal des Pilotes, gala des 30 ans de l'AGEPAC, le 10 décembre 2022 à l'Aéroclub de France, Paris. Billets, tombola et actualités du gala.",
    canonical: true,
    themeColor: 'rgb(0, 10, 51)',
    og: ['type' => 'website', 'siteName' => 'AGEPAC', 'locale' => 'fr_FR'],
    ogImage: ['url' => url('poster.jpg'), 'alt' => "Affiche du Bal des Pilotes, gala des 30 ans de l'AGEPAC", 'width' => 2560, 'height' => 2560],
    twitter: ['card' => 'summary'],
);
