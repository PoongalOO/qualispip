<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function genie_qualispip_purger_historique_dist($t) {
	include_spip('base/abstract_sql');
	include_spip('inc/config');

	$jours = (int) lire_config('qualispip/jours_conservation', 180);
	$date_limite = date('Y-m-d H:i:s', strtotime('-' . $jours . ' days'));

	$audits = sql_allfetsel(
		'id_audit',
		'spip_qualispip_audits',
		'date_creation < ' . sql_quote($date_limite)
	);

	foreach ($audits as $audit) {
		$id_audit = (int) $audit['id_audit'];
		sql_delete('spip_qualispip_exports', 'id_audit=' . $id_audit);
		sql_delete('spip_qualispip_runs', 'id_audit=' . $id_audit);
		sql_delete('spip_qualispip_resultats', 'id_audit=' . $id_audit);
		sql_delete('spip_qualispip_pages', 'id_audit=' . $id_audit);
		sql_delete('spip_qualispip_audits', 'id_audit=' . $id_audit);
	}

	return 1;
}
