<?php

/**
 * schema.org Organization as JSON-LD, built from the company data of the
 * general settings plus the social profiles maintained in the SEO tab.
 */

$organization = $site->seoOrganization();

// name and url alone describe nothing – only render once there is at least
// one real piece of company information to publish
$substance = ['logo', 'email', 'telephone', 'address', 'sameAs'];

if (array_intersect($substance, array_keys($organization)) === []) {
    return;
}

?>
<script type="application/ld+json">
    <?= json_encode($organization, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>
