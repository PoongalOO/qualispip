<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_lister_fichiers_referentiels() {
	$base = _DIR_PLUGIN_QUALISPIP . 'referentiels/';
	if (!is_dir($base)) {
		return [];
	}

	$fichiers = glob($base . '*.json');
	return $fichiers ?: [];
}

function qualispip_lire_referentiel_json($fichier) {
	if (!file_exists($fichier)) {
		return [];
	}

	$contenu = file_get_contents($fichier);
	$donnees = json_decode($contenu, true);

	return is_array($donnees) ? $donnees : [];
}

function qualispip_lister_regles_fichiers() {
	$toutes = [];

	foreach (qualispip_lister_fichiers_referentiels() as $fichier) {
		$regles = qualispip_lire_referentiel_json($fichier);
		foreach ($regles as $regle) {
			if (!empty($regle['code'])) {
				$toutes[$regle['code']] = $regle;
			}
		}
	}

	return $toutes;
}

function qualispip_charger_referentiels_en_base($forcer = false) {
	include_spip('base/abstract_sql');

	$regles = qualispip_lister_regles_fichiers();

	foreach ($regles as $code => $regle) {
		$existe = sql_fetsel(
			'id_regle, date_maj',
			'spip_qualispip_regles',
			'code=' . sql_quote($code)
		);

		if ($existe && !$forcer) {
			continue;
		}

		$jeu = [
			'code' => $code,
			'referentiel' => $regle['referentiel'] ?? '',
			'titre' => $regle['titre'] ?? '',
			'description' => $regle['description'] ?? '',
			'objectif' => $regle['objectif'] ?? '',
			'niveau' => $regle['niveau'] ?? 'normal',
			'poids' => (float) ($regle['poids'] ?? 1),
			'methode' => $regle['methode'] ?? '',
			'parametres_json' => json_encode($regle['parametres'] ?? [], JSON_UNESCAPED_UNICODE),
			'actif' => 1,
			'version_regle' => $regle['version_regle'] ?? '1.0.0',
			'origine' => $regle['origine'] ?? 'qualispip',
			'date_maj' => date('Y-m-d H:i:s'),
		];

		if ($existe) {
			sql_updateq('spip_qualispip_regles', $jeu, 'code=' . sql_quote($code));
		} else {
			sql_insertq('spip_qualispip_regles', $jeu);
		}
	}
}

function qualispip_lister_regles_actives() {
	include_spip('base/abstract_sql');

	$res = sql_allfetsel('*', 'spip_qualispip_regles', 'actif=1', '', 'referentiel, code');
	$regles = [];

	foreach ($res as $row) {
		$row['parametres'] = json_decode($row['parametres_json'] ?? '[]', true);
		$regles[] = $row;
	}

	return $regles;
}
