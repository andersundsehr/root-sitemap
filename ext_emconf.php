<?php

/** @var string $_EXTKEY */
$EM_CONF[$_EXTKEY] = [
    'title' => 'root_sitemap',
    'description' => '/sitemap.xml will show all language sitemaps',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.3.99',
        ],
    ],
    'autoload' => [
        'psr-4' => [
            'AUS\\RootSitemap\\' => 'Classes/',
        ],
    ],
];
