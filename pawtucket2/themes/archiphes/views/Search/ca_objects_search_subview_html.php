<?php
require_once __CA_APP_DIR__.'/helpers/archiphesAccessHelpers.php';
$result = $this->getVar('result');
$access_values = caGetUserAccessValues($this->request);
$count = (int)$this->getVar('count');
$per_page = 24;
$page = max(1, (int)$this->request->getParameter('page', pInteger));
$pages = max(1, (int)ceil($count / $per_page));
$page = min($page, $pages);
$result->seek(($page - 1) * $per_page);
$shown = 0;
$search = (string)$this->getVar('search');
?>
<div class="row archiphes-results-grid">
<?php while ($shown < $per_page && $result->nextHit()):
	$shown++;
	$id = (int)$result->get('ca_objects.object_id');
	$title = $result->get('ca_objects.preferred_labels.name');
		$idno = $result->get('ca_objects.idno');
		$date = preg_replace('!;.*$!', '', (string)$result->get('ca_objects.date'));
		$site = $result->get('ca_places.preferred_labels.name', ['delimiter' => ', ']);
        $object = new ca_objects($id);
        $image = archiphesImageTag($this->request, $object, (string)$title);
        if (!$image) $image = '<span class="archiphes-image-unavailable">Image on request</span>';
		$detail_url = caNavUrl($this->request, '', 'Detail', 'objects/'.$id);
	?>
		<div class="col-sm-4">
			<article class="archiphes-card archiphes-result-card">
				<a class="archiphes-card-image" href="<?= $detail_url; ?>" aria-label="View photograph: <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"><?= $image; ?></a>
			<div class="archiphes-card-body">
				<h2><a href="<?= $detail_url; ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></a></h2>
				<p class="archiphes-record-id"><?= htmlspecialchars($idno, ENT_QUOTES, 'UTF-8'); ?></p>
				<?php if ($date): ?><p><strong>Date:</strong> <?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
				<?php if ($site): ?><p><strong>Site:</strong> <?= htmlspecialchars($site, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
			</div>
		</article>
	</div>
<?php endwhile; ?>
</div>
<?php if ($pages > 1): ?>
<nav aria-label="Photograph results pages" class="archiphes-pagination">
	<?php if ($page > 1): ?><a class="btn btn-default" href="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index', ['search' => $search, 'page' => $page - 1]); ?>">Previous</a><?php endif; ?>
	<span>Page <?= $page; ?> of <?= $pages; ?></span>
	<?php if ($page < $pages): ?><a class="btn btn-default" href="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index', ['search' => $search, 'page' => $page + 1]); ?>">Next</a><?php endif; ?>
</nav>
<?php endif; ?>
