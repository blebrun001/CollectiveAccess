<?php
$result = $this->getVar('result');
$access_values = caGetUserAccessValues($this->request);
?>
<div class="row archiphes-results-grid">
<?php while ($result->nextHit()):
	$id = (int)$result->get('ca_objects.object_id');
	$title = $result->get('ca_objects.preferred_labels.name');
	$idno = $result->get('ca_objects.idno');
	$date = preg_replace('!;.*$!', '', (string)$result->get('ca_objects.date'));
	$site = $result->get('ca_places.preferred_labels.name', ['delimiter' => ', ']);
	$image = $result->get('ca_object_representations.media.medium', ['checkAccess' => $access_values]);
	$detail_url = caNavUrl($this->request, '', 'Detail', 'objects/'.$id);
?>
	<div class="col-sm-4">
		<article class="archiphes-card archiphes-result-card">
			<a class="archiphes-card-image" href="<?= $detail_url; ?>"><?= $image; ?></a>
			<div class="archiphes-card-body">
				<h2><a href="<?= $detail_url; ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></a></h2>
				<p class="text-muted"><?= htmlspecialchars($idno, ENT_QUOTES, 'UTF-8'); ?></p>
				<?php if ($date): ?><p><strong>Date:</strong> <?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
				<?php if ($site): ?><p><strong>Site:</strong> <?= htmlspecialchars($site, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
			</div>
		</article>
	</div>
<?php endwhile; ?>
</div>
