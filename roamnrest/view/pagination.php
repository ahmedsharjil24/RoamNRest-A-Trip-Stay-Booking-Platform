<?php
function render_pagination($page, $total, $per, $params = []) {
    unset($params['page']);
    $pages = max(1, (int)ceil($total / $per));
    echo '<div class="pager-row"><span class="muted">' . (int)$total . ' result(s)</span><span>';
    if ($pages > 1) for ($i = 1; $i <= $pages; $i++) {
        echo $i === $page ? '<span class="pg cur">' . $i . '</span>' : '<a href="?' . e(http_build_query($params + ['page' => $i])) . '">' . $i . '</a>';
    }
    echo '</span></div>';
}
