<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2).'/setup.php';
require_once __CA_APP_DIR__.'/helpers/utilityHelpers.php';
require_once __CA_APP_DIR__.'/helpers/listHelpers.php';
require_once __CA_MODELS_DIR__.'/ca_metadata_elements.php';
require_once __CA_MODELS_DIR__.'/ca_editor_ui_screens.php';

$g_ui_locale = 'en_US';
$g_ui_locale_id = 1;
initializeLocale($g_ui_locale);

function checkErrors(BaseModel $model, string $action): void
{
    if (!$model->numErrors()) {
        return;
    }
    $errors = array_map(
        static fn($error): string => $error->getErrorDescription(),
        $model->errors()
    );
    throw new RuntimeException($action.': '.implode('; ', $errors));
}

$code = 'archiphes_scanner';
$element = new ca_metadata_elements();
if (!$element->load(['element_code' => $code, 'deleted' => 0])) {
    $element->setMode(ACCESS_WRITE);
    $element->set(['element_code' => $code, 'datatype' => __CA_ATTRIBUTE_VALUE_TEXT__]);
    $element->insert();
    checkErrors($element, 'Creating scanner field');
    $element->addLabel(
        ['name' => 'Numériseur', 'description' => 'Personne ayant réalisé le scan photographique.'],
        1,
        null,
        true
    );
    checkErrors($element, 'Labelling scanner field');
}

$typeId = (int)caGetListItemID('object_types', 'photography');
if (!$typeId) {
    throw new RuntimeException('Photograph type not found');
}
$db = $element->getDb();
$restriction = $db->query(
    'SELECT restriction_id FROM ca_metadata_type_restrictions WHERE element_id = ? AND table_num = 57 AND type_id = ?',
    (int)$element->getPrimaryKey(),
    $typeId
);
if (!$restriction->nextRow()) {
    $element->addTypeRestriction(57, $typeId, [
        'minAttributesPerRow' => 0,
        'maxAttributesPerRow' => 1,
        'minimumAttributeBundlesToDisplay' => 1,
    ]);
    checkErrors($element, 'Restricting scanner field');
}

$screen = $db->query(
    'SELECT s.screen_id FROM ca_editor_ui_screens s
     INNER JOIN ca_editor_uis u ON u.ui_id = s.ui_id
     WHERE u.editor_type = 57 AND u.editor_code = ? AND s.idno = ?',
    'objects_ui',
    'basic'
);
if (!$screen->nextRow()) {
    throw new RuntimeException('Object editor screen not found');
}
$screenId = (int)$screen->get('screen_id');
$placement = $db->query(
    'SELECT placement_id FROM ca_editor_ui_bundle_placements WHERE screen_id = ? AND bundle_name = ?',
    $screenId,
    'ca_objects.'.$code
);
if (!$placement->nextRow()) {
    $editor = new ca_editor_ui_screens($screenId);
    $editor->setMode(ACCESS_WRITE);
    if (!$editor->addPlacement('ca_objects.'.$code, $code, [], null, [])) {
        checkErrors($editor, 'Adding scanner field to editor');
        throw new RuntimeException('Could not add scanner field to editor');
    }
}
print "Scanner metadata field ready\n";
