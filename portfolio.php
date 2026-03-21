<?php
    $pageClass = 'portfolio';

    $portfolio = [
        'penndutch' => [
            'name' => 'Penn Dutch Structures',
            'url' => 'https://www.penndutchstructures.com/',
            'description' => '
                • Basic Wordpress Site<br/>
                • ACF/Gutenberg Blocks<br/>
            '
        ],
        'act' => [
            'name' => 'ACT - Advanced Cooling Technologies',
            'url' => 'https://www.1-act.com/',
            'description' => '
                • WooCommerce Site<br/>
                • ACF/Gutenberg Blocks<br/>
            '
        ],
        'ara' => [
            'name' => 'ARA - Antenna Research Associates',
            'url' => 'https://ara-inc.com/',
            'description' => '
                • WooCommerce Site<br/>
                • ACF/Gutenberg Blocks<br/>
            '
        ],
        'mechanical' => [
            'name' => 'Strasburg Rail Road - Mechanical Services',
            'url' => 'https://web.archive.org/web/20260101072713/https://mechanical.strasburgrailroad.com/',
            'description' => '
                • Basic Wordpress Site<br/>
                • ACF/Gutenberg Blocks<br/>
            '
        ],
        'gilbert' => [
            'name' => 'Gilbert Architects',
            'url' => 'https://www.gilbertarchitects.com/',
            'description' => '
                • Basic Wordpress Site<br/>
                • ACF/Gutenberg Blocks<br/>
            '
        ],
        'conrad' => [
            'name' => 'Conrad Seigal',
            'url' => 'https://conradsiegel.com/',
            'description' => '
                • Basic Wordpress Site<br/>
                • ACF/Gutenberg Blocks<br/>
            '
        ]        
    ];

?>
<!DOCTYPE html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Angie Schmitt</title>
        <?php include( './includes/head.php' ); ?>

        <link rel="stylesheet" href="./assets/dist/css/<?=$pageClass?>.min.css" />
        <script src="./assets/dist/<?=$pageClass?>.js"></script>
    </head>
    <body class="<?= $pageClass ?>">
        <div class="page-wrapper">
            <?php include( './includes/site-header.php' ); ?>
            <div class="content">
                <div class="content__inner">
                    <div class="portfolio">
                        <?php foreach ( $portfolio as $ident => $entry) : ?>
                        <div class="entry <?= $ident ?>">
                            <div class="screenshot <?= $ident ?>"></div>
                            <div class="details">
                                <a class="name" href="<?= $entry['url'] ?>"><?= $entry['name'] ?></a>
                                <div class="description">
                                    <?= $entry['description'] ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php include( './includes/site-footer.php' ); ?>
        </div>
    </body>
</html>
