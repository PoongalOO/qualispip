<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_upgrade($nom_meta_base_version, $version_cible) {
	$maj = [];

	$maj['create'] = [
		['maj_tables', ['spip_qualispip_audits', 'spip_qualispip_pages', 'spip_qualispip_resultats', 'spip_qualispip_regles', 'spip_qualispip_runs', 'spip_qualispip_exports']],
		['qualispip_installer_referentiels_defaut'],
	];

	include_spip('base/upgrade');
	maj_plugin($nom_meta_base_version, $version_cible, $maj);
}

function qualispip_vider_tables($nom_meta_base_version) {
	include_spip('base/abstract_sql');

	sql_drop_table('spip_qualispip_exports');
	sql_drop_table('spip_qualispip_runs');
	sql_drop_table('spip_qualispip_resultats');
	sql_drop_table('spip_qualispip_pages');
	sql_drop_table('spip_qualispip_regles');
	sql_drop_table('spip_qualispip_audits');

	effacer_meta($nom_meta_base_version);
}

function qualispip_installer_referentiels_defaut() {
	include_spip('inc/qualispip_referentiels');
	qualispip_charger_referentiels_en_base(true);
}
