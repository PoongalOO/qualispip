<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function formulaires_qualispip_configurer_regle_charger_dist($id_regle) {
	include_spip('base/abstract_sql');

	$regle = sql_fetsel('*', 'spip_qualispip_regles', 'id_regle=' . (int) $id_regle);

	if (!$regle) {
		return [];
	}

	return [
		'id_regle' => (int) $id_regle,
		'poids' => $regle['poids'],
		'actif' => $regle['actif'],
	];
}

function formulaires_qualispip_configurer_regle_verifier_dist($id_regle) {
	$erreurs = [];

	if ((float) _request('poids') < 0) {
		$erreurs['poids'] = _T('info_obligatoire');
	}

	return $erreurs;
}

function formulaires_qualispip_configurer_regle_traiter_dist($id_regle) {
	include_spip('base/abstract_sql');

	sql_updateq('spip_qualispip_regles', [
		'poids' => (float) _request('poids'),
		'actif' => (int) _request('actif'),
		'date_maj' => date('Y-m-d H:i:s'),
	], 'id_regle=' . (int) $id_regle);

	return [
		'message_ok' => 'Règle mise à jour.',
	];
}
