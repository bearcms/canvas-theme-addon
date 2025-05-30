<?php
/*
 * Canvas Theme addon for Bear CMS
 * https://github.com/bearcms/canvas-theme-addon
 * Copyright (c) Amplilabs Ltd.
 * Free to use under the MIT license.
 */

echo '<html>';
echo '<head>';
echo '<meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,minimal-ui">';

echo '<style>';
echo 'html,body{padding:0;margin:0;min-height:100%;}';
echo '*{outline:none;-webkit-tap-highlight-color:rgba(0,0,0,0);}';
echo '</style>';
echo '</head>';

echo '<body class="template-body">';
echo '<div class="template-content">';
echo '{{body}}';
echo '</div>';
echo '</body>';

echo '</html>';
