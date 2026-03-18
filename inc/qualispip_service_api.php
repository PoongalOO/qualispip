<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_api_get_audit($id_audit) {
	include_spip('base/abstract_sql');

	$audit = sql_fetsel('*', 'spip_qualispip_audits', 'id_audit=' . (int) $id_audit);
	if (!$audit) {
		return null;
	}

	$pages = sql_allfetsel('*', 'spip_qualispip_pages', 'id_audit=' . (int) $id_audit, '', 'score_page ASC');
	$resultats = sql_allfetsel('*', 'spip_qualispip_resultats', 'id_audit=' . (int) $id_audit, '', 'referentiel, code_regle');

	return [
		'audit' => $audit,
		'pages' => $pages,
		'resultats' => $resultats,
	];
}
