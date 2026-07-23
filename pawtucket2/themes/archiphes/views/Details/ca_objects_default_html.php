<?php
$object = $this->getVar('item');
$title = $object->get('ca_objects.preferred_labels.name');
$idno = $object->get('ca_objects.idno');
$description = $object->get('ca_objects.description');
$date = preg_replace('!;.*$!', '', (string)$object->get('ca_objects.date'));
$credit = $object->get('ca_objects.credit_line');
$site = $object->get('ca_places.preferred_labels.name', ['delimiter' => ', ']);
$keywords = $object->get('ca_objects.archiphes_keywords');
$rights = $object->get('ca_objects.archiphes_rights');
$policy = trim((string)$object->get('ca_objects.archiphes_access_policy'));
$collection = $object->get('ca_collections.preferred_labels.name', ['delimiter' => ', ']);
$access_values = caGetUserAccessValues($this->request);
$is_restricted = ($policy === 'restricted');
$display_version = $is_restricted ? 'archiphes_public' : 'large';
$image = $object->get("ca_object_representations.media.{$display_version}", ['checkAccess' => $access_values]);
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
	<div class="col-xs-4 text-left">{{{previousLink}}}</div>
	<div class="col-xs-4 text-center">{{{resultsLink}}}</div>
	<div class="col-xs-4 text-right">{{{nextLink}}}</div>
</div>
<article class="row archiphes-detail">
	<div class="col-sm-7">
		<div class="archiphes-detail-media"><?= $image; ?></div>
		<div class="archiphes-media-access">
			<?php if ($download_url): ?>
				<a class="archiphes-action archiphes-action-primary" href="<?= htmlspecialchars($download_url, ENT_QUOTES, 'UTF-8'); ?>">
					<span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span>
					Download HD
				</a>
			<?php elseif ($is_restricted): ?>
				<a class="archiphes-action archiphes-action-primary" href="<?= htmlspecialchars($request_url, ENT_QUOTES, 'UTF-8'); ?>">
					Request HD access
				</a>
				<?php if (!$this->request->isLoggedIn()): ?>
					<?= caNavLink($this->request, 'Member login', 'archiphes-action archiphes-action-secondary', '', 'LoginReg', 'LoginForm'); ?>
				<?php endif; ?>
			<?php endif; ?>
			<p class="archiphes-access-note">
				<?= $is_restricted
					? 'Public preview © IPHES-CERCA. The unwatermarked HD file is available to authorised members or on request.'
					: 'The unwatermarked HD file is available for public download. Please credit © IPHES-CERCA.'; ?>
			</p>
		</div>
	</div>
	<div class="col-sm-5">
		<?php if ($collection): ?><p class="archiphes-collection-name"><?= htmlspecialchars($collection, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
		<h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>
		<dl class="archiphes-metadata">
			<dt>Identifier</dt><dd><?= htmlspecialchars($idno, ENT_QUOTES, 'UTF-8'); ?></dd>
			<dt>Description</dt><dd><?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')); ?></dd>
			<dt>Date</dt><dd><?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8'); ?></dd>
			<dt>Photographer / Credit</dt><dd><?= htmlspecialchars($credit, ENT_QUOTES, 'UTF-8'); ?></dd>
			<dt>Site / Place</dt><dd><?= htmlspecialchars($site, ENT_QUOTES, 'UTF-8'); ?></dd>
			<dt>Keywords</dt><dd><?= htmlspecialchars($keywords, ENT_QUOTES, 'UTF-8'); ?></dd>
			<dt>Rights</dt><dd><?= htmlspecialchars($rights, ENT_QUOTES, 'UTF-8'); ?></dd>
			<dt>Access</dt><dd><?= $is_restricted ? 'Restricted HD access' : 'Open HD access'; ?></dd>
		</dl>
	</div>
</article>
