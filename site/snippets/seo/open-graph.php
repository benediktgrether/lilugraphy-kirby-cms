<?php

/**
 * Open Graph and X/Twitter card metadata. Both share the same resolved values
 * so that titles, descriptions and images only have to be maintained once.
 */

$og      = $site->seoOgIsEnabled();
$twitter = $site->seoTwitterIsEnabled();

if ($og === false && $twitter === false) {
    return;
}

$title       = $page->seoSocialTitle();
$description = $page->seoSocialDescription();
$image       = $page->seoSocialImage();

// social networks need an absolute url and a predictable aspect ratio.
// svg files are passed through untouched – they cannot be resized by GD.
$imageUrl = null;
$imageWidth = null;
$imageHeight = null;

if ($image) {
    if ($image->extension() === 'svg') {
        $imageUrl = $image->url();
    } else {
        $preview     = $image->crop(1200, 630);
        $imageUrl    = $preview->url();
        $imageWidth  = $preview->width();
        $imageHeight = $preview->height();
    }
}

?>
<?php if ($og): ?>
    <meta property="og:type" content="<?= esc($page->seoOgType()) ?>">
    <?php /* wie bei Yoast die wirksame Canonical, damit Shares und
             Suchmaschinen auf dieselbe URL zeigen */ ?>
    <meta property="og:url" content="<?= esc($page->seoCanonicalUrl()) ?>">
    <meta property="og:site_name" content="<?= esc($site->seoName()) ?>">
    <meta property="og:locale" content="<?= esc($site->seoLocale()) ?>">
    <meta property="og:title" content="<?= esc($title) ?>">
    <?php if ($description !== ''): ?>
        <meta property="og:description" content="<?= esc($description) ?>">
    <?php endif ?>
    <?php if ($imageUrl): ?>
        <meta property="og:image" content="<?= esc($imageUrl) ?>">
        <?php if ($imageWidth && $imageHeight): ?>
            <meta property="og:image:width" content="<?= $imageWidth ?>">
            <meta property="og:image:height" content="<?= $imageHeight ?>">
        <?php endif ?>
        <?php if ($image->alt()->isNotEmpty()): ?>
            <meta property="og:image:alt" content="<?= $image->alt()->esc() ?>">
        <?php endif ?>
    <?php endif ?>
<?php endif ?>

<?php if ($twitter): ?>
    <meta name="twitter:card" content="<?= $imageUrl ? 'summary_large_image' : 'summary' ?>">
    <meta name="twitter:title" content="<?= esc($title) ?>">
    <?php if ($description !== ''): ?>
        <meta name="twitter:description" content="<?= esc($description) ?>">
    <?php endif ?>
    <?php if ($imageUrl): ?>
        <meta name="twitter:image" content="<?= esc($imageUrl) ?>">
    <?php endif ?>
<?php endif ?>
