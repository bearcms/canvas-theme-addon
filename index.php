<?php

/*
 * Canvas Theme addon for Bear CMS
 * https://github.com/bearcms/canvas-theme-addon
 * Copyright (c) Amplilabs Ltd.
 * Free to use under the MIT license.
 */

use BearFramework\App;

$app = App::get();

$app->bearCMS->themes
    ->register('bearcms/canvas', function (\BearCMS\Themes\Theme $theme) use ($app): void {
        $context = $app->contexts->get(__DIR__);

        $app->localization
            ->addDictionary('en', function () use ($context) {
                return include $context->dir . '/locales/en.php';
            })
            ->addDictionary('bg', function () use ($context) {
                return include $context->dir . '/locales/bg.php';
            });

        $context->assets
            ->addDir('assets');

        $theme->version = '1.0';

        $theme->get = function (\BearCMS\Themes\Theme\Customizations $customizations, array $cntx) use ($app, $context) {
            $templateFilename = $context->dir . '/components/template.php';
            $template = (static function ($__filename) {
                ob_start();
                include $__filename;
                return ob_get_clean();
            })($templateFilename);
            if ($app->bearCMS->hasEventListeners('internalBearCMSCanvasThemeGet')) {
                $eventDetails = new stdClass();
                $eventDetails->template = $template;
                $app->bearCMS->dispatchEvent('internalBearCMSCanvasThemeGet', $eventDetails);
                $template = $eventDetails->template;
            }
            return $template;
        };

        $theme->manifest = function () use ($app, $context, $theme) {
            $manifest = $theme->makeManifest();
            $manifest->name = __('bearcms.themes.canvas.name');
            $manifest->description = __('bearcms.themes.canvas.description');
            $manifest->author = [
                'name' => 'BearCMS Team',
                'url' => 'https://bearcms.com/addons/',
                'email' => 'addons@bearcms.com',
            ];
            $manifest->media = [
                [
                    'filename' => $context->dir . '/assets/1.jpg',
                    'width' => 1680,
                    'height' => 1260,
                ]
            ];
            if ($app->bearCMS->hasEventListeners('internalBearCMSCanvasThemeManifest')) {
                $eventDetails = new stdClass();
                $eventDetails->manifest = $manifest;
                $app->bearCMS->dispatchEvent('internalBearCMSCanvasThemeManifest', $eventDetails);
                $manifest = $eventDetails->manifest;
            }
            return $manifest;
        };


        $theme->options = function () use ($app, $context, $theme, &$updateValues) {
            $options = $theme->makeOptions(); // used inside

            $options
                ->addElementsGroup('elements', '.template-content');

            $options
                ->addPagesGroup([
                    "cssOptions" => ["*/hoverState", "*/activeState", "*/focusState", "*/screenSizeState"]
                ]);

            $windowGroup = $options->addGroup(__("bearcms.themes.canvas.options.Window"));
            $windowGroup
                ->addOption("body", "css", "", [
                    "cssTypes" => ["cssPadding", "cssBorder", "cssBackground"],
                    "cssOptions" => ["*/hoverState", "*/screenSizeState", "*/pageTypeState", "*/tagsState"],
                    "cssOutput" => [
                        ["selector", ".template-body"]
                    ],
                    "defaultValue" => "{\"background-color\":\"#ffffff\"}"
                ]);

            if ($app->bearCMS->hasEventListeners('internalBearCMSCanvasThemeOptions')) {
                $eventDetails = new stdClass();
                $eventDetails->options = $options;
                $app->bearCMS->dispatchEvent('internalBearCMSCanvasThemeOptions', $eventDetails);
                $options = $eventDetails->options;
            }
            return $options;
        };

        if ($app->bearCMS->hasEventListeners('internalBearCMSCanvasThemeRegister')) {
            $eventDetails = new stdClass();
            $eventDetails->theme = $theme;
            $app->bearCMS->dispatchEvent('internalBearCMSCanvasThemeRegister', $eventDetails);
            $theme = $eventDetails->theme;
        }
    });
