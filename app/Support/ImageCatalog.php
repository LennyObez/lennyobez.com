<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Provenance of the site's original photographs per page, shared by the ImageObject JSON-LD and the IPTC
 * embedding, from the originals' EXIF; nothing is guessed. `creator` is set only for another photographer;
 * `thirdPartyRights` marks publication rights only: the owner's authorship and no licence fields.
 */
final readonly class ImageCatalog
{
    /**
     * @var array<string, list<array<string, mixed>>>
     */
    public const array PAGES = [
        'photography' => [
            [
                'path' => '/assets/images/photography/overview-1000.jpg',
                'width' => 1000, 'height' => 1250,
                'altKey' => 'photography.overview_alt',
                'thirdPartyRights' => true,
                'creator' => 'Anh Sophie',
                'creatorSameAs' => ['https://anhsn-vision.be/'],
                'credit' => 'Photo : Anh Sophie · anhsn-vision.be',
                'copyrightNotice' => '© Anh Sophie - Tous droits réservés. All rights reserved.',
                'subjectLenny' => true,
            ],
            [
                'path' => '/assets/images/photography/genres/portrait.jpg',
                'width' => 640, 'height' => 800,
                'altKey' => 'photography.index_genre_portrait_img_alt',
                'dateCreated' => '2024-09-22T12:21:00+02:00', 'year' => 2024,
                'camera' => 'Sony α7 III (ILCE-7M3)', 'lens' => 'Sony FE 28-70mm F3.5-5.6 OSS',
                'exposure' => '1/160 s · f/4 · ISO 1000 · 28 mm',
                'subjectPerson' => ['@type' => 'Person', 'name' => 'Maria-Cathena Deghislage'],
            ],
            [
                'path' => '/assets/images/photography/genres/corporate.jpg',
                'width' => 640, 'height' => 800,
                'altKey' => 'photography.index_genre_corporate_img_alt',
                'dateCreated' => '2022-04-21T12:31:00+02:00', 'year' => 2022,
                'camera' => 'Canon EOS 550D', 'lens' => 'Canon EF-S 18-55mm f/3.5-5.6 III',
                'exposure' => '1/40 s · f/3.5 · ISO 500 · 18 mm',
                'location' => 'eTeamsys, Boulevard de la Sauvenière 135, 4000 Liège, Belgique',
            ],
            [
                'path' => '/assets/images/photography/genres/automobile.jpg',
                'width' => 640, 'height' => 800,
                'altKey' => 'photography.index_genre_automobile_img_alt',
                'dateCreated' => '2025-05-31T14:07:00+02:00', 'year' => 2025,
                'camera' => 'Sony α7 III (ILCE-7M3)', 'lens' => 'Sony FE 50mm F1.8',
                'exposure' => '1/8000 s · f/1.8 · ISO 100 · 50 mm',
            ],
            [
                'path' => '/assets/images/photography/genres/aerial.jpg',
                'width' => 640, 'height' => 800,
                'altKey' => 'photography.index_genre_aerial_img_alt',
                'dateCreated' => '2020-06-19T20:19:00+02:00', 'year' => 2020,
                'camera' => 'DJI Mavic Air 2',
                'exposure' => '1/25 s · f/2.8 · ISO 110',
                'location' => 'Amay, province de Liège, Belgique',
            ],
            [
                'path' => '/assets/images/photography/genres/animals.jpg',
                'width' => 640, 'height' => 800,
                'altKey' => 'photography.index_genre_animals_img_alt',
                'dateCreated' => '2026-05-22T20:32:00+02:00', 'year' => 2026,
                'camera' => 'Sony α7 III (ILCE-7M3)', 'lens' => 'Sony FE 28-70mm F3.5-5.6 OSS',
                'exposure' => '1/250 s · f/5.6 · ISO 640 · 70 mm',
            ],
        ],
        'explore' => [
            [
                'path' => '/assets/images/explore/overview-1000.jpg',
                'width' => 1000, 'height' => 1250,
                'altKey' => 'explore.overview_alt',
                'dateCreated' => '2020-03-22T15:31:00+01:00', 'year' => 2020,
                'camera' => 'Canon EOS 550D', 'lens' => 'Canon EF 75-300mm f/4-5.6',
                'exposure' => '1/400 s · f/6.3 · ISO 100 · 135 mm',
                'creator' => 'Antoine Samson',
                'credit' => 'Antoine Samson (petit.vagabond)',
                'subjectLenny' => true,
            ],
            [
                'path' => '/assets/images/explore/genres/airsoft.jpg',
                'width' => 640, 'height' => 800,
                'altKey' => 'explore.index_genre_airsoft_img_alt',
                'dateCreated' => '2020-05-16T12:45:00+02:00', 'year' => 2020,
                'camera' => 'Nikon D610', 'lens' => 'Tamron SP 15-30mm F2.8 Di VC USD (A012N)',
                'exposure' => '1/500 s · f/11 · ISO 1600 · 30 mm',
            ],
            [
                'path' => '/assets/images/explore/genres/freesolo.jpg',
                'width' => 640, 'height' => 800,
                'altKey' => 'explore.index_genre_freesolo_img_alt',
                'dateCreated' => '2020-06-15T19:25:00+02:00', 'year' => 2020,
                'camera' => 'Nikon D610', 'lens' => 'Tamron SP 15-30mm F2.8 Di VC USD (A012N)',
                'exposure' => '1/400 s · f/2.8 · ISO 250 · 15 mm',
            ],
            [
                'path' => '/assets/images/explore/genres/offroad.jpg',
                'width' => 640, 'height' => 800,
                'altKey' => 'explore.index_genre_offroad_img_alt',
                'dateCreated' => '2022-04-17T16:22:00+02:00', 'year' => 2022,
                'camera' => 'DJI Mavic Air 2',
                'exposure' => '1/1500 s · f/2.8 · ISO 100',
            ],
            [
                'path' => '/assets/images/explore/genres/parkour.jpg',
                'width' => 640, 'height' => 800,
                'altKey' => 'explore.index_genre_parkour_img_alt',
                'dateCreated' => '2020-07-13T19:46:00+02:00', 'year' => 2020,
                'camera' => 'Nikon D610', 'lens' => '70-300mm f/4-5.6',
                'exposure' => '1/250 s · f/4 · ISO 100 · 70 mm',
            ],
            [
                'path' => '/assets/images/explore/genres/urbex.jpg',
                'width' => 640, 'height' => 800,
                'altKey' => 'explore.index_genre_urbex_img_alt',
                'dateCreated' => '2020-06-11T21:55:00+02:00', 'year' => 2020,
                'camera' => 'Nikon D610', 'lens' => '70-300mm f/4-5.6',
                'exposure' => '1/1600 s · f/5.6 · ISO 2000 · 300 mm',
            ],
            [
                'path' => '/assets/images/explore/urban-climbing.jpg',
                'width' => 1600, 'height' => 900,
                'altKey' => 'explore.index_gp_figure_img_alt',
                'dateCreated' => '2020-09-10T18:14:00+02:00', 'year' => 2020,
                'camera' => 'Nikon D610', 'lens' => '50mm f/1.4',
                'exposure' => '1/4000 s · f/1.4 · ISO 250 · 50 mm',
            ],
        ],
        'about' => [
            [
                'path' => '/assets/images/about/portrait.jpg',
                'width' => 1000, 'height' => 1250,
                'altKey' => 'about.portrait_alt',
                'dateCreated' => '2020-06-09T18:47:00+02:00', 'year' => 2020,
                'camera' => 'Nikon D610', 'lens' => '50mm f/1.4',
                'exposure' => '1/1000 s · f/1.4 · ISO 125 · 50 mm',
                'creator' => 'Antoine Samson',
                'credit' => 'Antoine Samson (petit.vagabond)',
                'subjectLenny' => true,
            ],
        ],
    ];
}
