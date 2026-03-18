<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function formulaires_qualispip_comparer_audits_charger_dist() {
	return [
		'id_audit_a' => _request('id_audit_a'),
		'id_audit_b' => _request('id_audit_b'),
	];
}

function formulaires_qualispip_comparer_audits_verifier_dist() {
	$erreurs = [];

	if (!(int) _request('id_audit_a')) {
		$erreurs['id_audit_a'] = _T('info_obligatoire');
	}

	if (!(int) _request('id_audit_b')) {
		$erreurs['id_audit_b'] = _T('info_obligatoire');
	}

	if ((int) _request('id_audit_a') === (int) _request('id_audit_b')) {
		$erreurs['id_audit_b'] = 'Choisir deux audits différents.';
	}

	return $erreurs;
}

function formulaires_qualispip_comparer_audits_traiter_dist() {
	return [
		'redirect' => generer_url_ecrire('qualispip_comparaison', 'id_audit_a=' . (int) _request('id_audit_a') . '&id_audit_b=' . (int) _request('id_audit_b')),
	];
}
