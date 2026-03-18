<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_exporter_audit_csv($id_audit) {
	include_spip('base/abstract_sql');
	include_spip('inc/flock');

	$resultats = sql_allfetsel(
		'id_page, code_regle, referentiel, etat, poids, score_obtenu, message_court, valeur_mesuree',
		'spip_qualispip_resultats',
		'id_audit=' . (int) $id_audit,
		'',
		'referentiel, code_regle'
	);

	$fichier = _DIR_TMP . 'qualispip-export-audit-' . (int) $id_audit . '.csv';
	$fp = fopen($fichier, 'w');

	if (!$fp) {
		return false;
	}

	fputcsv($fp, ['id_page', 'code_regle', 'referentiel', 'etat', 'poids', 'score_obtenu', 'message_court', 'valeur_mesuree'], ';');

	foreach ($resultats as $row) {
		fputcsv($fp, $row, ';');
	}

	fclose($fp);

	sql_insertq('spip_qualispip_exports', [
		'id_audit' => (int) $id_audit,
		'format' => 'csv',
		'fichier' => $fichier,
		'date_export' => date('Y-m-d H:i:s'),
		'id_auteur' => (int) ($GLOBALS['visiteur_session']['id_auteur'] ?? 0),
		'meta_json' => json_encode(['type' => 'resultats'], JSON_UNESCAPED_UNICODE),
	]);

	return $fichier;
}

function qualispip_exporter_audit_json($id_audit) {
	include_spip('base/abstract_sql');

	$audit = sql_fetsel('*', 'spip_qualispip_audits', 'id_audit=' . (int) $id_audit);
	$pages = sql_allfetsel('*', 'spip_qualispip_pages', 'id_audit=' . (int) $id_audit);
	$resultats = sql_allfetsel('*', 'spip_qualispip_resultats', 'id_audit=' . (int) $id_audit);

	$data = [
		'audit' => $audit,
		'pages' => $pages,
		'resultats' => $resultats,
	];

	$fichier = _DIR_TMP . 'qualispip-export-audit-' . (int) $id_audit . '.json';
	file_put_contents($fichier, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

	sql_insertq('spip_qualispip_exports', [
		'id_audit' => (int) $id_audit,
		'format' => 'json',
		'fichier' => $fichier,
		'date_export' => date('Y-m-d H:i:s'),
		'id_auteur' => (int) ($GLOBALS['visiteur_session']['id_auteur'] ?? 0),
		'meta_json' => json_encode(['type' => 'audit_complet'], JSON_UNESCAPED_UNICODE),
	]);

	return $fichier;
}

function qualispip_exporter_audit_markdown($id_audit) {
	include_spip('base/abstract_sql');

	$audit = sql_fetsel('*', 'spip_qualispip_audits', 'id_audit=' . (int) $id_audit);
	$pages = sql_allfetsel('*', 'spip_qualispip_pages', 'id_audit=' . (int) $id_audit, '', 'score_page ASC', '0,20');

	$md = [];
	$md[] = '# Audit QualiSPIP #' . (int) $id_audit;
	$md[] = '';
	$md[] = '- Titre : ' . ($audit['titre'] ?? '');
	$md[] = '- Statut : ' . ($audit['statut'] ?? '');
	$md[] = '- Score global : ' . ($audit['score_global'] ?? '');
	$md[] = '- Pages analysées : ' . ($audit['nb_pages_analysees'] ?? 0);
	$md[] = '';
	$md[] = '## Pages les plus faibles';
	$md[] = '';
	$md[] = '| URL | Score | Code HTTP |';
	$md[] = '|---|---:|---:|';

	foreach ($pages as $page) {
		$md[] = '| ' . str_replace('|', '\|', (string) $page['url']) . ' | ' . $page['score_page'] . ' | ' . $page['code_http'] . ' |';
	}

	$fichier = _DIR_TMP . 'qualispip-export-audit-' . (int) $id_audit . '.md';
	file_put_contents($fichier, implode("\n", $md));

	sql_insertq('spip_qualispip_exports', [
		'id_audit' => (int) $id_audit,
		'format' => 'md',
		'fichier' => $fichier,
		'date_export' => date('Y-m-d H:i:s'),
		'id_auteur' => (int) ($GLOBALS['visiteur_session']['id_auteur'] ?? 0),
		'meta_json' => json_encode(['type' => 'synthese'], JSON_UNESCAPED_UNICODE),
	]);

	return $fichier;
}
