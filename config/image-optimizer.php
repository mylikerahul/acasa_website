<?php

return [
    /*
     * The optimization levels. You can specify an optimization level for each tool.
     * Possible values from 0 to 7: 0 being no optimization and 7 the maximum optimization.
     */
    'optimizers' => [
        Spatie\ImageOptimizer\Optimizers\Jpegoptim::class => [
            '-m85', // Set the optimization level for jpegoptim
        ],
        Spatie\ImageOptimizer\Optimizers\Pngquant::class => [
            '--force', // Forcibly rewrite the output file
        ],
        Spatie\ImageOptimizer\Optimizers\Optipng::class => [
            '-i0', // Set the optimization level for optipng
            '-o2', // Optimization level 2
        ],
        Spatie\ImageOptimizer\Optimizers\Svgo::class => [
            '--disable=cleanupIDs', // Disable cleanup of IDs
        ],
    ],
];
