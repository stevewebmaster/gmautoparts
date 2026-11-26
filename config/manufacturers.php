<?php

/**
 * Homepage “Our Popular Brands” slider: maps each SVG in public/images/manufacturers
 * to the make string used in parts & vehicles filters (?make=).
 *
 * Only the makes G&M stock parts for. Logos for other makes stay in the folder,
 * so a make can be added back with one line here.
 */
return [
    'popular' => [
        ['file' => 'holden.svg', 'make' => 'Holden', 'label' => 'Holden'],
        ['file' => 'chrysler-svgrepo-com.svg', 'make' => 'Chrysler', 'label' => 'Chrysler'],
        ['file' => 'dodge-svgrepo-com.svg', 'make' => 'Dodge', 'label' => 'Dodge'],
        ['file' => 'jeep-alt-svgrepo-com.svg', 'make' => 'Jeep', 'label' => 'Jeep'],
        ['file' => 'daihatsu.svg', 'make' => 'Daihatsu', 'label' => 'Daihatsu'],
        ['file' => 'cadillac-svgrepo-com.svg', 'make' => 'Cadillac', 'label' => 'Cadillac'],
        ['file' => 'chevrolet-svgrepo-com.svg', 'make' => 'Chevrolet', 'label' => 'Chevrolet'],
    ],
];
