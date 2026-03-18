<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function action_qualispip_toggle_regle_dist() {
	$securiser_action = charger_fonction('securiser_action', 'inc');
	$id_regle = (int) $securiser_action();

	include_spip('base/abstract_sql');

	$regle = sql_fetsel('id_regle, actif', 'spip_qualispip_regles', 'id_regle=' . $id_regle);
	if (!$regle) {
		return;
	}

	$nouvel_etat = ((int) $regle['actif'] === 1) ? 0 : 1;

	sql_updateq('spip_qualispip_regles', [
		'actif' => $nouvel_etat,
		'date_maj' => date('Y-m-d H:i:s'),
	], 'id_regle=' . $id_regle);
}
