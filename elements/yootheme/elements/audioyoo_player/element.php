<?php

namespace YOOtheme;

return [
    'transforms' => [

        'render' => function ($node) {

            $config = app(Config::class);
            if ($config('app.isCustomizer')) {
                $node->attrs['data-preview'] = 'reload';
            }

        },

    ]
];
