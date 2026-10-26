<div class="faq-list">
<?php foreach ($faqs as $faq): ?><details><summary><?= e($faq['question']) ?></summary><p><?= e($faq['answer']) ?></p></details><?php endforeach; ?>
</div>
