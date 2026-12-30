<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

use Rector\Config\RectorConfig;
use Rector\Php80\Rector\ClassMethod\AddParamBasedOnParentClassMethodRector;
use Rector\Php82\Rector\Class_\ReadOnlyClassRector;

// Same rule sets as SymfonyMigrate.sh, PHP and Symfony targets read from composer.json
return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withPhpSets()
    // Cache kept in the repository, so runs in other repositories neither compete with it nor empty it; bin/ci.sh leaves it out of its copy
    ->withCache(cacheDirectory: __DIR__ . '/.rector.cache')
    ->withComposerBased(symfony: true, doctrine: true)
    // Turns annotations into attributes, since without this set a leftover @Route or @Assert is a mere comment to Symfony 8
    ->withAttributesSets(symfony: true, doctrine: true, sensiolabs: true)
    // Drops two rules that would block overriding readonly services or break compilation after a variadic $args kept in CrudControllers
    ->withSkip([
        AddParamBasedOnParentClassMethodRector::class,
        ReadOnlyClassRector::class,
    ]);
