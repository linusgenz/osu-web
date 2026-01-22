<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'no_scope' => [
        'name' => 'No Scope',
        'description' => 'Hides the cursor based on your combo count.',

        'settings' => [
            'hidden_combo' => [
                'label' => 'Hidden at combo',
                'description' => 'The combo count at which the cursor becomes completely hidden',
                'always_hidden' => 'always hidden',
            ],
        ],
    ],
];
