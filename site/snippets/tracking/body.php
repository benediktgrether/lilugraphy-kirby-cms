<?php

/**
 * Additional scripts that the editor placed at position "body".
 * Rendered directly after the opening <body> tag.
 */

?>
<?php foreach ($site->trackingScriptsFor('body') as $script): ?>
    <?php snippet('tracking/script', [
        'code'     => $script->code()->value(),
        'category' => $script->category()->value(),
        'service'  => $script->name()->value(),
    ]) ?>
<?php endforeach ?>
