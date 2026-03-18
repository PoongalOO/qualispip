<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_runlog_demarrer($id_audit, $phase, $message = '', array $contexte = []) {
	include_spip('base/abstract_sql');

	return sql_insertq('spip_qualispip_runs', [
		'id_audit' => (int) $id_audit,
		'phase' => (string) $phase,
		'statut' => 'en_cours',
		'message' => $message,
		'contexte_json' => json_encode($contexte, JSON_UNESCAPED_UNICODE),
		'date_debut' => date('Y-m-d H:i:s'),
	]);
}

function qualispip_runlog_terminer($id_run, $statut = 'ok', $message = '', array $contexte = []) {
	include_spip('base/abstract_sql');

	$run = sql_fetsel('date_debut', 'spip_qualispip_runs', 'id_run=' . (int) $id_run);
	$duree_ms = 0;

	if (!empty($run['date_debut']) && $run['date_debut'] !== '0000-00-00 00:00:00') {
		$duree_ms = (int) round((time() - strtotime($run['date_debut'])) * 1000);
	}

	sql_updateq('spip_qualispip_runs', [
		'statut' => $statut,
		'message' => $message,
		'contexte_json' => json_encode($contexte, JSON_UNESCAPED_UNICODE),
		'date_fin' => date('Y-m-d H:i:s'),
		'duree_ms' => $duree_ms,
	], 'id_run=' . (int) $id_run);
}

function qualispip_runlog_info($id_audit, $phase, $message, array $contexte = []) {
	$id_run = qualispip_runlog_demarrer($id_audit, $phase, $message, $contexte);
	qualispip_runlog_terminer($id_run, 'ok', $message, $contexte);
	return $id_run;
}

function qualispip_runlog_error($id_audit, $phase, $message, array $contexte = []) {
	$id_run = qualispip_runlog_demarrer($id_audit, $phase, $message, $contexte);
	qualispip_runlog_terminer($id_run, 'error', $message, $contexte);
	return $id_run;
}
