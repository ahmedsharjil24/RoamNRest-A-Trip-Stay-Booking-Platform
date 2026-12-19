</main>
<?php foreach (($extraJs ?? []) as $js): ?><script src="<?= e($js) ?>"></script><?php endforeach; ?>
</body></html>
