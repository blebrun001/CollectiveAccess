<?php
declare(strict_types=1);
putenv('OMP_NUM_THREADS=1');
putenv('MAGICK_THREAD_LIMIT=1');
require_once dirname(__DIR__, 2).'/setup.php';
require_once __CA_APP_DIR__.'/helpers/utilityHelpers.php';
require_once __CA_APP_DIR__.'/helpers/listHelpers.php';
require_once __CA_MODELS_DIR__.'/ca_objects.php';
require_once __CA_MODELS_DIR__.'/ca_collections.php';
require_once __CA_MODELS_DIR__.'/ca_metadata_elements.php';
require_once __CA_MODELS_DIR__.'/ca_editor_ui_screens.php';

$g_ui_locale='en_US'; $g_ui_locale_id=1; initializeLocale($g_ui_locale);
function checkModel(BaseModel $model, string $context): void {
    if ($model->numErrors()) {
        $errors = array_map(static fn($e) => $e->getErrorDescription(), $model->errors());
        throw new RuntimeException($context.': '.implode('; ', $errors));
    }
}
$fields = [
 'afg_cote' => ['Cote d’origine', 'Cote extraite du nom du fichier'],
 'afg_fonds' => ['Fonds d’origine', 'Nom du fonds'],
 'afg_dossier' => ['Dossier d’origine', 'Nom du dossier source'],
 'afg_serie' => ['Série d’origine', 'Série issue du nom du dossier'],
 'afg_cote_debut' => ['Cote de début', 'Première cote du nom du dossier'],
 'afg_cote_fin' => ['Cote de fin', 'Dernière cote du nom du dossier'],
 'afg_chemin' => ['Chemin d’origine', 'Chemin relatif du fichier source'],
 'afg_mots_hierarchiques' => ['Mots-clés hiérarchiques', 'Mots-clés hiérarchisés intégrés à l’image'],
 'afg_metadonnees' => ['Métadonnées source', 'Métadonnées ExifTool extraites du fichier'],
 'afg_points_verifier' => ['Points à vérifier', 'Points de l’inventaire à examiner'],
 'afg_sha256' => ['Empreinte SHA-256', 'Empreinte du fichier source'],
];
$typeId = (int)caGetListItemID('object_types','photography');
foreach ($fields as $code => [$label,$description]) {
 $element = new ca_metadata_elements();
 if (!$element->load(['element_code'=>$code,'deleted'=>0])) {
  $element->setMode(ACCESS_WRITE);
  $element->set(['element_code'=>$code,'datatype'=>__CA_ATTRIBUTE_VALUE_TEXT__]);
  $element->insert(); checkModel($element, $code);
  $element->addLabel(['name'=>$label,'description'=>$description],1,null,true); checkModel($element,$code);
 }
 $db=$element->getDb();
 $q=$db->query('SELECT restriction_id FROM ca_metadata_type_restrictions WHERE element_id=? AND table_num=57 AND type_id=?',(int)$element->getPrimaryKey(),$typeId);
 if (!$q->nextRow()) {
  $element->addTypeRestriction(57,$typeId,['minAttributesPerRow'=>0,'maxAttributesPerRow'=>1,'minimumAttributeBundlesToDisplay'=>1]); checkModel($element,$code);
 }
}
if (in_array('--setup', $argv, true)) { print "Metadata fields ready\n"; exit(0); }
foreach ($fields as $code => $fieldDefinition) {
 $q=$db->query('SELECT placement_id FROM ca_editor_ui_bundle_placements WHERE screen_id=40 AND bundle_name=?','ca_objects.'.$code);
 if (!$q->nextRow()) {
  $screen=new ca_editor_ui_screens(40); $screen->setMode(ACCESS_WRITE);
  if (!$screen->addPlacement('ca_objects.'.$code,$code,[],null,[])) { checkModel($screen,$code); throw new RuntimeException($code.' placement'); }
 }
}
$manifest=json_decode(file_get_contents('/tmp/arxiu-import.json'),true,512,JSON_THROW_ON_ERROR);
if (in_array('--collections', $argv, true)) {
 foreach ($manifest as $row) {
  $name=$row['Collection validée'] ?: $row['Collection proposée'];
  if (!$name) continue;
  $code=match($name) {
   'Atapuerca Archive'=>'ARCHIPHES-ATAPUERCA',
   'Abric Romaní'=>'ARCHIPHES-ABRIC-ROMANI',
   default=>'AFG-COL-'.strtoupper(substr(hash('sha256',$name),0,16)),
  };
  $collection=new ca_collections();
  if ($collection->load(['idno'=>$code,'deleted'=>0])) continue;
  $collection->setMode(ACCESS_WRITE);
  $collection->set(['locale_id'=>1,'type_id'=>(int)caGetListItemID('collection_types','internal'),'idno'=>$code,'access'=>1,'status'=>4]);
  $collection->insert(); checkModel($collection,$name);
  $collection->addLabel(['name'=>$name],1,null,true); checkModel($collection,$name);
 }
 print "Collections ready\n"; exit(0);
}
$limit=(int)($argv[1] ?? 0); $done=0; $errors=0;
$shard=(int)($argv[2] ?? 0); $shards=(int)($argv[3] ?? 1);
foreach ($manifest as $row) {
 $id=$row['Identifiant AFG proposé'];
 if ((hexdec(substr(hash('sha256',$id),0,6)) % $shards) !== $shard) continue;
 if (!empty($argv[4]) && $row['Fichier d’origine'] !== $argv[4] && $id !== $argv[4]) continue;
 if (($argv[5] ?? '') === 'skip-tmp' && str_ends_with(strtolower($row['Fichier d’origine']), '.tmp')) continue;
 if (($argv[5] ?? '') === 'normal' && max((int)$row['Largeur (px)'], (int)$row['Hauteur (px)']) > 3000) continue;
 if (($argv[5] ?? '') === 'large' && max((int)$row['Largeur (px)'], (int)$row['Hauteur (px)']) <= 3000) continue;
 try {
  $object=new ca_objects();
  if (!$object->load(['idno'=>$id,'deleted'=>0])) {
   $object->setMode(ACCESS_WRITE);
   $object->set(['type_id'=>$typeId,'locale_id'=>1,'idno'=>$id,'access'=>1,'status'=>4]);
   $object->insert(); checkModel($object,$id.' insert');
  }
  $object->setMode(ACCESS_WRITE);
  if (!$object->getPreferredLabelCount()) {
   $object->addLabel(['name'=>$row['Légende retenue'] ?: $row['Fichier d’origine']],1,null,true); checkModel($object,$id.' label');
  }
  $attrs=[
   'archiphes_scanner'=>$row['Numériseur'], 'afg_cote'=>$row['Cote d’origine'], 'afg_fonds'=>$row['Fonds'],
   'afg_dossier'=>$row['Dossier d’origine'], 'afg_serie'=>$row['Série d’origine'], 'afg_cote_debut'=>$row['Cote de début'],
   'afg_cote_fin'=>$row['Cote de fin'], 'afg_chemin'=>$row['Chemin depuis Photos'], 'afg_sha256'=>$row['SHA-256'],
   'afg_mots_hierarchiques'=>$row['Mots-clés hiérarchiques'], 'afg_points_verifier'=>$row['Points à vérifier'],
   'afg_metadonnees'=>json_encode($row['metadonnees_brutes'], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR),
   'archiphes_keywords'=>$row['Mots-clés retenus'], 'description'=>$row['Légende retenue'],
  ];
  foreach ($attrs as $code=>$value) {
   if ($value === null || $value === '') continue;
   if (!$object->get('ca_objects.'.$code)) {
    if (!$object->addAttribute([$code=>(string)$value,'locale_id'=>1],$code)) { checkModel($object,$id.' '.$code); throw new RuntimeException($id.' attribute '.$code); }
   }
  }
  $object->update(); checkModel($object,$id.' attributes');
  $collectionName=$row['Collection validée'] ?: $row['Collection proposée'];
  if ($collectionName) {
   $collectionCode=match($collectionName) {
     'Atapuerca Archive'=>'ARCHIPHES-ATAPUERCA',
     'Abric Romaní'=>'ARCHIPHES-ABRIC-ROMANI',
     default=>'AFG-COL-'.strtoupper(substr(hash('sha256',$collectionName),0,16)),
   };
   $collection=new ca_collections();
   if (!$collection->load(['idno'=>$collectionCode,'deleted'=>0])) {
    $collection->setMode(ACCESS_WRITE);
    $collection->set(['locale_id'=>1,'type_id'=>(int)caGetListItemID('collection_types','internal'),'idno'=>$collectionCode,'access'=>1,'status'=>4]);
    $collection->insert(); checkModel($collection,$id.' collection');
    $collection->addLabel(['name'=>$collectionName],1,null,true); checkModel($collection,$id.' collection label');
   }
   $db=$object->getDb();
   $q=$db->query('SELECT relation_id FROM ca_objects_x_collections WHERE object_id=? AND collection_id=?',(int)$object->getPrimaryKey(),(int)$collection->getPrimaryKey());
   if (!$q->nextRow() && !$object->addRelationship('ca_collections',(int)$collection->getPrimaryKey(),116)) { checkModel($object,$id.' collection link'); throw new RuntimeException($id.' collection link'); }
  }
  if ($row['Fiche existante à relier']) {
   $existing=new ca_objects();
   if (!$existing->load(['idno'=>$row['Fiche existante à relier'],'deleted'=>0])) throw new RuntimeException($id.' missing existing record');
   $a=(int)$object->getPrimaryKey(); $b=(int)$existing->getPrimaryKey();
   $q=$object->getDb()->query('SELECT relation_id FROM ca_objects_x_objects WHERE (object_left_id=? AND object_right_id=?) OR (object_left_id=? AND object_right_id=?)',$a,$b,$b,$a);
   if (!$q->nextRow() && !$object->addRelationship('ca_objects',$b,127)) { checkModel($object,$id.' object link'); throw new RuntimeException($id.' object link'); }
  }
  if (!count($object->getRepresentationIDs())) {
   $parts=explode('/',$row['Chemin depuis Photos'],2);
   $path='/var/www/html/import/arxiu-global/'.($parts[1] ?? '');
   if (!is_file($path) || hash_file('sha256',$path)!==$row['SHA-256']) throw new RuntimeException($id.' file missing or changed');
   $rep=$object->addRepresentation($path,140,1,4,1,true,['idno'=>$id.'-media','name'=>$row['Fichier d’origine']],['original_filename'=>$row['Fichier d’origine'],'returnRepresentation'=>true]);
   if (!$rep) { checkModel($object,$id.' media'); throw new RuntimeException($id.' media failure'); }
  }
  $done++;
  if ($done%50===0) { print "Processed $done\n"; flush(); }
 } catch (Throwable $e) { $errors++; fwrite(STDERR, $id.': '.$e->getMessage()."\n"); }
 if ($limit && $done+$errors >= $limit) break;
}
print "Processed $done, errors $errors\n";
exit($errors ? 1 : 0);
