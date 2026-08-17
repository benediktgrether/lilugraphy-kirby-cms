<?php

/**
 * Single source of the SEO metadata in the <head>. Title, description and
 * canonical are always rendered exactly once, Open Graph and X/Twitter cards
 * only if they are switched on in the dashboard.
 *
 * All values come from the resolvers in site/plugins/seo/index.php, which
 * apply the chain "Seiten-SEO → globales SEO → generierter Fallback".
 */

$description = $page->seoMetaDescription();
$robots      = $page->seoRobots();

?>
<title><?= esc($page->seoMetaTitle()) ?></title>
<?php if ($description !== ''): ?>
    <meta name="description" content="<?= esc($description) ?>">
<?php endif ?>
<?php if ($robots !== ''): ?>
    <meta name="robots" content="<?= esc($robots) ?>">
<?php endif ?>
<link rel="canonical" href="<?= esc($page->seoCanonicalUrl()) ?>">

<?php snippet('seo/open-graph') ?>
<?php snippet('seo/schema-organization') ?>
