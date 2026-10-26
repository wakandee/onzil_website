<?php
$groups = [];
foreach ($business['services'] as $entry) { $groups[$entry['category']][] = $entry; }
foreach ($groups as $category => $services):
?>
<section class="service-category" id="<?= e(strtolower(str_replace(' ', '-', $category))) ?>" aria-label="<?= e($category) ?>">
<h2><?= e($category) ?></h2>
<?php require __DIR__ . '/service-list.php'; ?>
</section>
<?php endforeach; ?>
