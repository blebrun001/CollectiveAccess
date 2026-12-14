<?php
require_once __CA_APP_DIR__.'/helpers/archiphesAccessHelpers.php';
MetaTagManager::setWindowTitle('Archiphes');
$access_values = caGetUserAccessValues($this->request);
$public_record_count = ca_objects::find(['deleted' => 0], ['checkAccess' => $access_values, 'returnAs' => 'count']);
// Return visible direct children so every collection can present its own hierarchy.
$collection_model = new ca_collections();
$get_subcollections = function ($parent_id) use ($collection_model, $access_values) {
	$result = $collection_model->getDb()->query(
		"SELECT c.collection_id, l.name FROM ca_collections c
		 INNER JOIN ca_collection_labels l ON l.collection_id = c.collection_id AND l.is_preferred = 1
		 WHERE c.parent_id = ? AND c.deleted = 0 AND c.access IN (?)
		 GROUP BY c.collection_id, l.name ORDER BY l.name", $parent_id, $access_values
	);
	$children = [];
	while ($result->nextRow()) { $children[] = ['id' => (int)$result->get('collection_id'), 'name' => $result->get('name')]; }
	return $children;
};
$render_subcollections = function ($children) use ($collection_model, $access_values) {
	foreach ($children as $child) {
		$objects = $collection_model->getDb()->query(
			"SELECT o.object_id FROM ca_objects o INNER JOIN ca_objects_x_collections r ON r.object_id = o.object_id
			 WHERE r.collection_id = ? AND o.deleted = 0 AND o.access IN (?) ORDER BY o.object_id", $child['id'], $access_values
		);
		$image = '';
		while ($objects->nextRow() && !$image) {
			$object = new ca_objects((int)$objects->get('object_id'));
			$image = archiphesImageTag($this->request, $object, $child['name']);
		}
		$image = preg_replace('!<img\s!', '<img loading="lazy" decoding="async" ', (string)$image, 1);
		$display_name = preg_replace('!^.*?\s*/\s*!', '', $child['name']);
		$name = htmlspecialchars($display_name, ENT_QUOTES, 'UTF-8');
		$url = htmlspecialchars(caNavUrl($this->request, '', 'MultiSearch', 'Index') . '?' . http_build_query(['search' => $child['name']]), ENT_QUOTES, 'UTF-8');
		?>
		<div class="col-sm-4"><article class="archiphes-card">
			<?php if ($image): ?><a href="<?= $url; ?>" class="archiphes-card-image" aria-label="Explore subcollection: <?= $name; ?>"><?= $image; ?></a><?php endif; ?>
			<div class="archiphes-card-body"><h3><a href="<?= $url; ?>"><?= $name; ?> (sub-collection)</a></h3></div>
		</article></div>
		<?php
	}
};
$atapuerca = ca_collections::find(['idno' => 'ARCHIPHES-ATAPUERCA', 'deleted' => 0], ['returnAs' => 'firstModelInstance']);
$atapuerca_children = $atapuerca ? $get_subcollections($atapuerca->getPrimaryKey()) : [];
$abric = ca_collections::find(['idno' => 'ARCHIPHES-ABRIC-ROMANI', 'deleted' => 0], ['returnAs' => 'firstModelInstance']);
$abric_children = $abric ? $get_subcollections($abric->getPrimaryKey()) : [];
$get_collection_idnos = function ($collection, $limit) use ($collection_model, $access_values) {
	if (!$collection) { return []; }
	$result = $collection_model->getDb()->query(
		"SELECT o.idno FROM ca_objects o INNER JOIN ca_objects_x_collections r ON r.object_id = o.object_id
		 WHERE r.collection_id = ? AND o.deleted = 0 AND o.access IN (?) ORDER BY o.object_id LIMIT ".(int)$limit,
		$collection->getPrimaryKey(), $access_values
	);
	$ids = [];
	while ($result->nextRow()) { $ids[] = $result->get('idno'); }
	return $ids;
};
$featured_idnos = $get_collection_idnos($atapuerca, 3);
$abric_idnos = $get_collection_idnos($abric, 2);
$hero_object = $featured_idnos ? ca_objects::find(['idno' => $featured_idnos[0], 'deleted' => 0], ['returnAs' => 'firstModelInstance']) : null;
$hero_title = $hero_object ? $hero_object->get('ca_objects.preferred_labels.name') : '';
$hero_image = $hero_object ? archiphesImageTag($this->request, $hero_object, (string)$hero_title) : '';
?>
<section class="archiphes-hero<?= $hero_image ? '' : ' archiphes-hero-text-only'; ?>" aria-labelledby="archive-heading">
	<div class="archiphes-hero-copy">
		<h1 id="archive-heading">Photographic archive</h1>
		<p class="archiphes-hero-description">Explore the photographic collections of IPHES-CERCA, documenting archaeological research, fieldwork and scientific heritage.</p>
		<p class="archiphes-archive-count"><?= number_format($public_record_count); ?> <?= $public_record_count == 1 ? 'photograph' : 'photographs'; ?> available in the archive</p>
		<form class="archiphes-primary-search" role="search" aria-label="Photographic archive" action="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index'); ?>">
			<label class="sr-only" for="homeSearchInput">Search the archive</label>
			<div class="input-group">
				<input type="search" class="form-control" id="homeSearchInput" name="search" placeholder="Search the archive" autocomplete="off">
				<span class="input-group-btn"><button class="btn btn-default" type="submit">Search</button></span>
			</div>
		</form>
		<p class="archiphes-browse-all"><a class="btn btn-default" href="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index', ['search' => '*']); ?>">Browse all photographs</a></p>
	</div>
	<?php if ($hero_image): ?>
	<figure class="archiphes-hero-visual">
		<?= $hero_image; ?>
		<figcaption class="archiphes-hero-caption">
			<a href="<?= caNavUrl($this->request, '', 'Detail', 'objects/'.$hero_object->getPrimaryKey()); ?>"><?= htmlspecialchars($hero_title, ENT_QUOTES, 'UTF-8'); ?></a>
			<span class="archiphes-record-id"><?= htmlspecialchars($featured_idnos[0], ENT_QUOTES, 'UTF-8'); ?></span>
		</figcaption>
	</figure>
	<?php endif; ?>
</section>

<section class="archiphes-featured" aria-labelledby="featured-heading">
	<div class="row">
		<div class="col-sm-8">
			
			<h2 id="featured-heading">Atapuerca Archive</h2>
			<p>Explore the collections documenting excavation areas, fieldwork and archaeological materials at Atapuerca.</p>
		</div>
		<div class="col-sm-4 text-right archiphes-featured-action">
			<a class="btn btn-default" href="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index', ['search' => 'Atapuerca']); ?>">Explore the collection</a>
		</div>
	</div>
	<div class="row archiphes-featured-grid">
<?php if ($atapuerca_children): $render_subcollections($atapuerca_children); else: foreach ($featured_idnos as $idno):
		$t_object = ca_objects::find(['idno' => $idno, 'deleted' => 0], ['returnAs' => 'firstModelInstance']);
		if (!$t_object) { continue; }
		$title = $t_object->get('ca_objects.preferred_labels.name');
		$image = archiphesImageTag($this->request, $t_object, (string)$title);
		$detail_url = caNavUrl($this->request, '', 'Detail', 'objects/'.$t_object->getPrimaryKey());
	?>
			<div class="col-sm-4">
				<article class="archiphes-card">
					<a href="<?= $detail_url; ?>" class="archiphes-card-image" aria-label="View photograph: <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"><?= $image; ?></a>
					<div class="archiphes-card-body">
						<h3><a href="<?= $detail_url; ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></a></h3>
						<p class="archiphes-record-id"><?= htmlspecialchars($idno, ENT_QUOTES, 'UTF-8'); ?></p>
					</div>
				</article>
			</div>
<?php endforeach; endif; ?>
	</div>
</section>

<section class="archiphes-featured" aria-labelledby="abric-heading">
	<div class="row">
		<div class="col-sm-8">
			<h2 id="abric-heading">Abric Romaní</h2>
			<p>Photographs from the Abric Romaní archaeological site.</p>
		</div>
		<div class="col-sm-4 text-right archiphes-featured-action">
			<a class="btn btn-default" href="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index', ['search' => 'Abric Romaní']); ?>">Explore the collection</a>
		</div>
	</div>
	<div class="row archiphes-featured-grid">
<?php if ($abric_children): $render_subcollections($abric_children); else: foreach ($abric_idnos as $idno):
		$t_object = ca_objects::find(['idno' => $idno, 'deleted' => 0], ['returnAs' => 'firstModelInstance']);
		if (!$t_object) { continue; }
		$title = $t_object->get('ca_objects.preferred_labels.name');
		$image = archiphesImageTag($this->request, $t_object, (string)$title);
		$image = preg_replace('!<img\s!', '<img loading="lazy" decoding="async" ', (string)$image, 1);
		$detail_url = caNavUrl($this->request, '', 'Detail', 'objects/'.$t_object->getPrimaryKey());
?>
		<div class="col-sm-4">
			<article class="archiphes-card">
				<a href="<?= $detail_url; ?>" class="archiphes-card-image" aria-label="View photograph: <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"><?= $image; ?></a>
				<div class="archiphes-card-body">
					<h3><a href="<?= $detail_url; ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></a></h3>
					<p class="archiphes-record-id"><?= htmlspecialchars($idno, ENT_QUOTES, 'UTF-8'); ?></p>
				</div>
			</article>
		</div>
<?php endforeach; endif; ?>
	</div>
</section>

<?php
// Display other public top-level collections as they are added to Providence.
$collections = $collection_model->getDb()->query(
    "SELECT c.collection_id, l.name FROM ca_collections c
     INNER JOIN ca_collection_labels l ON l.collection_id = c.collection_id AND l.is_preferred = 1
     WHERE c.deleted = 0 AND c.parent_id IS NULL AND c.access IN (?)
       AND c.idno NOT IN ('ARCHIPHES-ATAPUERCA', 'ARCHIPHES-ABRIC-ROMANI')
     GROUP BY c.collection_id, l.name ORDER BY l.name", $access_values
);
while ($collections->nextRow()):
    $collection_id = (int)$collections->get('collection_id');
    $collection_name = $collections->get('name');
    $heading_id = 'collection-heading-'.$collection_id;
    $shown_photographs = 0;
    $children = $get_subcollections($collection_id);
    $objects = $collection_model->getDb()->query(
        "SELECT o.object_id FROM ca_objects o
         INNER JOIN ca_objects_x_collections r ON r.object_id = o.object_id
         WHERE r.collection_id = ? AND o.deleted = 0 AND o.access IN (?)
         ORDER BY o.object_id LIMIT 3", $collection_id, $access_values
    );
?>
<section class="archiphes-featured" aria-labelledby="<?= $heading_id; ?>">
    <div class="row">
        <div class="col-sm-8">
            <h2 id="<?= $heading_id; ?>"><?= htmlspecialchars($collection_name, ENT_QUOTES, 'UTF-8'); ?></h2>
        </div>
        <div class="col-sm-4 text-right archiphes-featured-action">
            <a class="btn btn-default" href="<?= htmlspecialchars(caNavUrl($this->request, '', 'MultiSearch', 'Index', ['search' => $collection_name]), ENT_QUOTES, 'UTF-8'); ?>">Explore the collection</a>
        </div>
    </div>
    <div class="row archiphes-featured-grid">
<?php if ($children): $render_subcollections($children); else: while ($objects->nextRow()):
        $t_object = new ca_objects((int)$objects->get('object_id'));
        $title = $t_object->get('ca_objects.preferred_labels.name');
        $idno = $t_object->get('ca_objects.idno');
        $image = archiphesImageTag($this->request, $t_object, (string)$title);
        if (!$image) { continue; }
        $shown_photographs++;
        $image = preg_replace('!<img\s!', '<img loading="lazy" decoding="async" ', (string)$image, 1);
        $detail_url = caNavUrl($this->request, '', 'Detail', 'objects/'.$t_object->getPrimaryKey());
?>
        <div class="col-sm-4">
            <article class="archiphes-card">
                <a href="<?= $detail_url; ?>" class="archiphes-card-image" aria-label="View photograph: <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"><?= $image; ?></a>
                <div class="archiphes-card-body">
                    <h3><a href="<?= $detail_url; ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></a></h3>
                    <p class="archiphes-record-id"><?= htmlspecialchars($idno, ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </article>
        </div>
<?php endwhile; endif; ?>
    </div>
    <?php if (!$children && !$shown_photographs): ?><p>No public photographs available yet.</p><?php endif; ?>
</section>
<?php endwhile; ?>
