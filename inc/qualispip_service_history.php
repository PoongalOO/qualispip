<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_charger_audit($id_audit) {
	include_spip('base/abstract_sql');
	return sql_fetsel('*', 'spip_qualispip_audits', 'id_audit=' . (int) $id_audit);
}

function qualispip_lister_audits_recents($limite = 10) {
	include_spip('base/abstract_sql');
	return sql_allfetsel('*', 'spip_qualispip_audits', '', '', 'date_creation DESC', '0,' . (int) $limite);
}

function qualispip_comparer_audits($id_audit_a, $id_audit_b) {
	include_spip('base/abstract_sql');

	$a = qualispip_charger_audit($id_audit_a);
	$b = qualispip_charger_audit($id_audit_b);

	if (!$a || !$b) {
		return false;
	}

	return [
		'audit_a' => $a,
		'audit_b' => $b,
		'ecarts' => [
			'score_global' => round((float) $b['score_global'] - (float) $a['score_global'], 2),
			'nb_pages_analysees' => (int) $b['nb_pages_analysees'] - (int) $a['nb_pages_analysees'],
			'nb_ko' => (int) $b['nb_ko'] - (int) $a['nb_ko'],
			'nb_warning' => (int) $b['nb_warning'] - (int) $a['nb_warning'],
			'nb_ok' => (int) $b['nb_ok'] - (int) $a['nb_ok'],
		]
	];
}
