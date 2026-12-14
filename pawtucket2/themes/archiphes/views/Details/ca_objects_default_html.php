<?php
require_once __CA_APP_DIR__.'/helpers/archiphesAccessHelpers.php';
$object = $this->getVar('item');
$title = $object->get('ca_objects.preferred_labels.name');
$idno = $object->get('ca_objects.idno');
$description = $object->get('ca_objects.description');
$date = preg_replace('!;.*$!', '', (string)$object->get('ca_objects.date'));
$credit = $object->get('ca_objects.credit_line');
$scanner = trim((string)$object->get('ca_objects.archiphes_scanner'));
$site = $object->get('ca_places.preferred_labels.name', ['delimiter' => ', ']);
$structured_fields = [
    'arch_site_complex' => 'Archaeological complex', 'arch_site' => 'Archaeological site',
    'arch_site_area' => 'Site sector', 'arch_strat_level' => 'Stratigraphic level',
    'arch_geography' => 'Geographical location', 'arch_other_place' => 'Other place or landscape feature',
    'arch_people' => 'People depicted', 'arch_group' => 'People or group depicted',
    'arch_affiliation' => 'Affiliation of people depicted', 'arch_subject' => 'Subject depicted',
    'arch_material' => 'Type of archaeological material', 'arch_context' => 'Context of material',
    'arch_activity' => 'Activity depicted', 'arch_feature' => 'Archaeological feature',
    'arch_view' => 'View type', 'arch_review' => 'Terms to review',
];
$rights = trim((string)$object->get('ca_objects.archiphes_rights'));
// Old demo text asserted a watermark, rights and an access policy that are
// no longer authoritative. Keep it in Providence for review, not on the site.
if (in_array($rights, [
    'Public preview: © IPHES-CERCA. HD file available to IPHES-CERCA members or on request.',
    'HD download available to the public. Credit: © IPHES-CERCA.',
], true)) $rights = '';
$collection = $object->get('ca_collections.preferred_labels.name', ['delimiter' => ', ']);
$access_values = caGetUserAccessValues($this->request);
$policy = archiphesAccessMode($object);
$image = archiphesImageTag($this->request, $object, (string)$title, $policy === 'open_hd' ? 'full' : 'small');
$representation = $object->getPrimaryRepresentationInstance(['checkAccess' => $access_values]);
$can_download = $representation && caObjectsDisplayDownloadLink(
	$this->request,
	(int)$object->getPrimaryKey(),
	$representation
);
$download_url = $can_download ? caNavUrl($this->request, '', 'Detail', 'DownloadRepresentation', [
	'context' => 'objects',
	'id' => (int)$object->getPrimaryKey(),
	'representation_id' => (int)$representation->getPrimaryKey(),
	'version' => 'original',
]) : null;
$request_url = caNavUrl($this->request, '', 'Contact', 'Form', [
	'table' => 'ca_objects',
	'id' => (int)$object->getPrimaryKey(),
]);
?>
<div class="row archiphes-detail-navigation">
	<div class="col-xs-4 text-left archiphes-detail-previous">{{{previousLink}}}</div>
	<div class="col-xs-4 text-center archiphes-detail-results">{{{resultsLink}}}</div>
	<div class="col-xs-4 text-right archiphes-detail-next">{{{nextLink}}}</div>
</div>
<article class="archiphes-detail">
	<header class="archiphes-detail-heading">
		<?php if ($collection): ?><p class="archiphes-collection-name"><?= htmlspecialchars($collection, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
		<h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>
	</header>
	<div class="archiphes-detail-media"><?= $image; ?></div>
	<div class="archiphes-media-access">
		<?php if ($download_url): ?>
			<a class="archiphes-action archiphes-action-primary" href="<?= htmlspecialchars($download_url, ENT_QUOTES, 'UTF-8'); ?>">
				<span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span>
				Download HD
			</a>
		<?php else: ?>
            <a class="archiphes-action archiphes-action-primary" href="<?= htmlspecialchars($request_url, ENT_QUOTES, 'UTF-8'); ?>">Request image<?= $policy === 'sd_request' ? ' HD' : ''; ?></a>
        <?php endif; ?>
        <p class="archiphes-access-note"><?= $policy === 'open_hd' ? 'The HD image is available for download.' : ($policy === 'sd_request' ? 'A standard-resolution image is visible. Request the HD image.' : 'The image is available on request.'); ?></p>
	</div>
	<dl class="archiphes-metadata">
		<dt>Identifier</dt><dd><?= htmlspecialchars($idno, ENT_QUOTES, 'UTF-8'); ?></dd>
		<dt>Description</dt><dd><?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')); ?></dd>
		<dt>Date</dt><dd><?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8'); ?></dd>
		<dt>Photographer / Credit</dt><dd><?= htmlspecialchars($credit, ENT_QUOTES, 'UTF-8'); ?></dd>
		<?php if ($scanner !== ''): ?><dt>Digitised by</dt><dd><?= htmlspecialchars($scanner, ENT_QUOTES, 'UTF-8'); ?></dd><?php endif; ?>
		<dt>Site / Place</dt><dd><?= htmlspecialchars($site, ENT_QUOTES, 'UTF-8'); ?></dd>
        <?php foreach ($structured_fields as $code => $label):
            $value = trim((string)$object->get('ca_objects.'.$code));
            if ($value === '') continue;
        ?>
        <dt><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></dt><dd><?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?></dd>
        <?php endforeach; ?>
		<?php if ($rights !== ''): ?><dt>Rights</dt><dd><?= htmlspecialchars($rights, ENT_QUOTES, 'UTF-8'); ?></dd><?php endif; ?>
		<dt>Access</dt><dd><?= htmlspecialchars(['request_only' => 'Image on request', 'sd_request' => 'SD visible; HD on request', 'open_hd' => 'Open HD access'][$policy], ENT_QUOTES, 'UTF-8'); ?></dd>
	</dl>
</article>
<script>
jQuery(function () {
	jQuery('.archiphes-detail-previous a').attr('aria-label', 'Previous photograph');
	jQuery('.archiphes-detail-results a').attr('aria-label', 'Back to search results');
	jQuery('.archiphes-detail-next a').attr('aria-label', 'Next photograph');
});
</script>
