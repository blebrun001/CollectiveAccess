<?php
declare(strict_types=1);

// Run after backing up the database and media. Existing configured values are never overwritten.
if (PHP_SAPI !== 'cli') { exit(1); }
require_once dirname(__DIR__, 2).'/setup.php';
require_once __CA_APP_DIR__.'/helpers/utilityHelpers.php';
require_once __CA_APP_DIR__.'/helpers/listHelpers.php';
require_once __CA_MODELS_DIR__.'/ca_metadata_elements.php';
require_once __CA_MODELS_DIR__.'/ca_editor_ui_screens.php';
require_once __CA_MODELS_DIR__.'/ca_lists.php';
require_once __CA_MODELS_DIR__.'/ca_objects.php';
$g_ui_locale = 'en_US'; $g_ui_locale_id = 1; initializeLocale($g_ui_locale);
function assertOk($model, string $where): void {
    if ($model->numErrors()) throw new RuntimeException($where.': '.implode('; ', array_map(fn($e) => $e->getErrorDescription(), $model->errors())));
}
function ensureList(string $code, string $label, array $items): ca_lists {
    $list = new ca_lists();
    if (!$list->load(['list_code' => $code, 'deleted' => 0])) {
        $list->setMode(ACCESS_WRITE);
        $list->set(['list_code' => $code, 'is_system_list' => 0, 'is_hierarchical' => 0, 'use_as_vocabulary' => 0]);
        $list->insert(); assertOk($list, "create list $code");
        $list->addLabel(['name' => $label], 1, null, true); assertOk($list, "label list $code");
    }
    $root = $list->getRootItemIDForList($list->getPrimaryKey());
    foreach ($items as $code => $label) {
        $item = new ca_list_items();
        if (!$item->load(['list_id' => $list->getPrimaryKey(), 'idno' => $code, 'deleted' => 0])) {
            $item = $list->addItem($code, true, false, $root, null, $code, '', 0, 1);
            if (!$item) { assertOk($list, "create item $code"); throw new RuntimeException("Could not create $code"); }
            $item->addLabel(['name_singular' => $label, 'name_plural' => $label], 1, null, true);
            assertOk($item, "label item $code");
        }
    }
    return $list;
}
function ensureElement(string $code, string $label, ca_lists $list, int $type, int $screen): void {
    $element = new ca_metadata_elements();
    if (!$element->load(['element_code' => $code, 'deleted' => 0])) {
        $element->setMode(ACCESS_WRITE);
        $element->set(['element_code' => $code, 'datatype' => __CA_ATTRIBUTE_VALUE_LIST__, 'list_id' => $list->getPrimaryKey()]);
        $element->insert(); assertOk($element, "create element $code");
        $element->addLabel(['name' => $label, 'description' => $label], 1, null, true); assertOk($element, "label element $code");
    }
    if ((int)$element->get('list_id') !== (int)$list->getPrimaryKey()) throw new RuntimeException("Unexpected list for $code");
    $db = $element->getDb();
    $q = $db->query('SELECT restriction_id FROM ca_metadata_type_restrictions WHERE element_id=? AND table_num=57 AND type_id=?', (int)$element->getPrimaryKey(), $type);
    if (!$q->nextRow()) {
        $element->addTypeRestriction(57, $type, ['minAttributesPerRow' => 0, 'maxAttributesPerRow' => 1, 'minimumAttributeBundlesToDisplay' => 1]);
        assertOk($element, "type restriction $code");
    }
    $q = $db->query('SELECT placement_id FROM ca_editor_ui_bundle_placements WHERE screen_id=? AND bundle_name=?', $screen, 'ca_objects.'.$code);
    if (!$q->nextRow() && getenv('ARCH_PLACE') === '1') {
        $editor = new ca_editor_ui_screens($screen); $editor->setMode(ACCESS_WRITE);
        if (!$editor->addPlacement('ca_objects.'.$code, $code, [], null, [])) { assertOk($editor, "placement $code"); throw new RuntimeException("Could not place $code"); }
    }
}
$modeList = ensureList('archiphes_access_modes', 'Accès aux images', [
    'request_only' => 'Image sur demande', 'sd_request' => 'Image SD visible, HD sur demande', 'open_hd' => 'Image HD libre',
]);
$reviewList = ensureList('archiphes_review_states', 'Vérification de la notice', [
    'to_review' => 'À vérifier', 'reviewed' => 'Vérifiée',
]);
$type = (int)caGetListItemID('object_types', 'photography');
if (!$type) throw new RuntimeException('Photograph type not found');
$db = (new ca_objects())->getDb();
$q = $db->query("SELECT s.screen_id FROM ca_editor_ui_screens s JOIN ca_editor_uis u ON u.ui_id=s.ui_id WHERE u.editor_type=57 AND u.editor_code='objects_ui' AND s.idno='basic'");
if (!$q->nextRow()) throw new RuntimeException('Object editor screen not found');
$screen = (int)$q->get('screen_id');
ensureElement('arch_access_mode', 'Accès à l’image', $modeList, $type, $screen);
ensureElement('arch_review_status', 'Vérification de la notice', $reviewList, $type, $screen);
if (getenv('ARCH_PLACE') !== '1') { print "Fields created; rerun with ARCH_PLACE=1\n"; exit; }
$modeId = caGetListItemID('archiphes_access_modes', 'open_hd');
$reviewId = caGetListItemID('archiphes_review_states', 'to_review');
if (!$modeId || !$reviewId) throw new RuntimeException('Missing default list values');
$q = $db->query('SELECT object_id FROM ca_objects WHERE deleted=0 AND type_id=? AND idno<>? ORDER BY object_id', $type, 'README');
$ids = []; while ($q->nextRow()) $ids[] = (int)$q->get('object_id');
$updated = 0;
foreach ($ids as $id) {
    $object = new ca_objects($id); $object->setMode(ACCESS_WRITE); $changed = false;
    foreach (['arch_access_mode' => $modeId, 'arch_review_status' => $reviewId] as $element => $value) {
        if ($object->get('ca_objects.'.$element, ['returnIdno' => true])) continue;
        if (!$object->addAttribute([$element => $value, 'locale_id' => 1], $element)) { assertOk($object, "object $id, $element"); throw new RuntimeException("Could not add $element on $id"); }
        $changed = true;
    }
    if ($changed) { $object->update(); assertOk($object, "save object $id"); ++$updated; }
    if (($updated % 500) === 0 && $updated > 0) print "Updated $updated\n";
}
print 'Objects scanned: '.count($ids)."; updated: $updated\n";
