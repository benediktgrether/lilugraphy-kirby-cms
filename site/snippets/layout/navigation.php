<?php

/**
 * Hauptnavigation (Ticket 007, erweitert in Ticket 209).
 *
 * Der Snippet kennt die beiden Navigationsmodi nicht: `navigationItems()`
 * liefert automatische und Custom Navigation in derselben Form. Es gibt
 * deshalb nur eine Darstellung, keine zweite für den Custom-Modus.
 *
 * Dargestellt werden maximal zwei Ebenen – nicht durch eine Tiefenprüfung,
 * sondern weil es keine dritte Schleife gibt.
 */

$items = $site->navigationItems();

if ($items === []) {
    return;
}

?>

<?php /* Burger – nur unterhalb von 48rem sichtbar. Der barrierefreie Name
         bleibt konstant „Menü", den Zustand trägt `aria-expanded`; ein
         wechselndes Label würde Screenreader beides gleichzeitig ansagen
         lassen. Hier ist das Attribut auch pflegbar, weil JavaScript den
         Zustand hält – anders als beim Untermenü, das rein über CSS öffnet. */ ?>
<button
    type="button"
    class="site-nav__toggle"
    data-nav-toggle
    aria-controls="site-nav"
    aria-expanded="false">
    <span class="site-nav__burger" aria-hidden="true"></span>
    <span class="sr-only">Menü</span>
</button>

<nav class="site-nav" id="site-nav" data-nav-panel aria-label="Hauptnavigation">
    <ul class="site-nav__list text-sm text-slate-700">
        <?php foreach ($items as $index => $item): ?>
            <?php
            $children = $item['children'];

            // Verbindet den mobilen Aufklapp-Button mit seinem Untermenü
            $submenuId = 'site-nav-sub-' . $index;
            ?>

            <li class="site-nav__item">

                <?php if ($item['url'] === null): ?>

                    <?php /* Gruppe ohne eigenes Ziel. Ein <button> statt <span>,
                             damit sich das Untermenü auch per Tastatur öffnen
                             lässt – :focus-within braucht ein fokussierbares
                             Element. */ ?>
                    <?php /* Kein aria-expanded: das Menü öffnet rein über CSS
                             (:hover/:focus-within), es gäbe keinen Zustand, der
                             das Attribut mitpflegt. Ein dauerhaftes "false" wäre
                             bei geöffnetem Menü schlicht falsch. */ ?>
                    <button
                        type="button"
                        class="site-nav__link <?= $item['isOpen'] ? 'font-semibold text-slate-900' : '' ?>">
                        <?= esc($item['label']) ?>
                        <?php if ($children !== []): ?>
                            <span class="site-nav__caret" aria-hidden="true"></span>
                        <?php endif ?>
                    </button>

                <?php else: ?>

                    <a
                        class="site-nav__link <?= $item['isOpen'] ? 'font-semibold text-slate-900' : '' ?>"
                        href="<?= esc($item['url']) ?>"
                        <?= $item['isActive'] ? 'aria-current="page"' : '' ?>
                        <?= $item['target'] ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                        <?= esc($item['label']) ?>
                        <?php if ($item['target']): ?>
                            <span class="sr-only"> (öffnet in neuem Tab)</span>
                        <?php endif ?>
                        <?php if ($children !== []): ?>
                            <span class="site-nav__caret" aria-hidden="true"></span>
                        <?php endif ?>
                    </a>

                <?php endif ?>

                <?php if ($children !== []): ?>

                    <?php /* Aufklappen auf Mobil. Muss ein eigenes Bedienelement
                             neben dem Link sein – ein <button> darf nicht in
                             einem <a> stehen, und der Link soll weiterhin zu
                             seiner Seite führen. Auf dem Desktop ist der Button
                             `display: none` und damit auch nicht fokussierbar;
                             dort öffnet weiterhin :hover/:focus-within.
                             Der Name bleibt konstant, den Zustand trägt
                             aria-expanded. */ ?>
                    <button
                        type="button"
                        class="site-nav__expand"
                        data-nav-expand
                        aria-controls="<?= esc($submenuId) ?>"
                        aria-expanded="false">
                        <span class="site-nav__caret" aria-hidden="true"></span>
                        <span class="sr-only">Untermenü zu <?= esc($item['label']) ?></span>
                    </button>

                    <ul class="site-nav__submenu" id="<?= esc($submenuId) ?>">
                        <?php foreach ($children as $child): ?>
                            <li>
                                <a
                                    class="site-nav__sublink <?= $child['isOpen'] ? 'font-semibold text-slate-900' : '' ?>"
                                    href="<?= esc($child['url']) ?>"
                                    <?= $child['isActive'] ? 'aria-current="page"' : '' ?>
                                    <?= $child['target'] ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                                    <?= esc($child['label']) ?>
                                    <?php if ($child['target']): ?>
                                        <span class="sr-only"> (öffnet in neuem Tab)</span>
                                    <?php endif ?>
                                </a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>

            </li>
        <?php endforeach ?>
    </ul>
</nav>
