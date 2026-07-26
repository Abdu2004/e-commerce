<?php
/**
 * Category helper functions — supports unlimited nesting via parent_id.
 */

function getAllCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    return $stmt->fetchAll();
}

/**
 * Build a nested tree array from a flat category list.
 */
function buildCategoryTree($categories, $parentId = null) {
    $tree = [];
    foreach ($categories as $cat) {
        if ($cat['parent_id'] == $parentId) {
            $cat['children'] = buildCategoryTree($categories, $cat['id']);
            $tree[] = $cat;
        }
    }
    return $tree;
}

/**
 * Recursively render the category tree as an indented, nested <ul> list
 * with edit/delete action buttons.
 */
function renderCategoryList($tree, $depth = 0) {
    if (empty($tree)) return;
    echo '<ul class="category-tree" style="margin-left:' . ($depth * 20) . 'px;">';
    foreach ($tree as $cat) {
        $statusBadge = $cat['is_active']
            ? '<span class="badge badge-active">Active</span>'
            : '<span class="badge badge-inactive">Hidden</span>';

        echo '<li>';
        echo '<div class="category-row">';
        echo '<span class="cat-name"><i class="fa-solid fa-folder"></i> ' . htmlspecialchars($cat['name']) . '</span> ';
        echo $statusBadge;
        echo '<div class="cat-actions">';
        echo '<a href="categories.php?edit=' . $cat['id'] . '" class="btn-icon"><i class="fa-solid fa-pen"></i></a>';
        echo '<a href="category_delete.php?id=' . $cat['id'] . '" class="btn-icon btn-danger" onclick="return confirm(\'Delete this category? Subcategories will be deleted too.\')"><i class="fa-solid fa-trash"></i></a>';
        echo '</div>';
        echo '</div>';

        if (!empty($cat['children'])) {
            renderCategoryList($cat['children'], $depth + 1);
        }
        echo '</li>';
    }
    echo '</ul>';
}

/**
 * Build <option> tags for a parent-category <select> dropdown, indented by depth.
 * $excludeId prevents a category (and its own descendants) from being chosen
 * as its own parent when editing — this avoids circular references.
 */
function renderCategoryOptions($tree, $excludeId = null, $depth = 0) {
    $html = '';
    foreach ($tree as $cat) {
        if ($cat['id'] == $excludeId) {
            continue; // skip this branch entirely (skips its children too)
        }
        $prefix = str_repeat('— ', $depth);
        $html .= '<option value="' . $cat['id'] . '">' . $prefix . htmlspecialchars($cat['name']) . '</option>';
        if (!empty($cat['children'])) {
            $html .= renderCategoryOptions($cat['children'], $excludeId, $depth + 1);
        }
    }
    return $html;
}

/**
 * Ensure slug uniqueness by appending -2, -3, etc. if needed.
 */
function getUniqueSlug($pdo, $baseSlug, $excludeId = null) {
    $slug = $baseSlug;
    $i = 2;
    while (true) {
        $sql = "SELECT id FROM categories WHERE slug = ?" . ($excludeId ? " AND id != ?" : "");
        $params = $excludeId ? [$slug, $excludeId] : [$slug];
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if (!$stmt->fetch()) {
            return $slug;
        }
        $slug = $baseSlug . '-' . $i;
        $i++;
    }
}

/**
 * Get all descendant IDs of a category (used to block moving a category
 * under one of its own children — prevents circular tree references).
 */
function getDescendantIds($categories, $parentId) {
    $ids = [];
    foreach ($categories as $cat) {
        if ($cat['parent_id'] == $parentId) {
            $ids[] = $cat['id'];
            $ids = array_merge($ids, getDescendantIds($categories, $cat['id']));
        }
    }
    return $ids;
}
