<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_declarer_tables_interfaces($interfaces) {
	$interfaces['table_des_tables']['qualispip_audits'] = 'qualispip_audits';
	$interfaces['table_des_tables']['qualispip_pages'] = 'qualispip_pages';
	$interfaces['table_des_tables']['qualispip_resultats'] = 'qualispip_resultats';
	$interfaces['table_des_tables']['qualispip_regles'] = 'qualispip_regles';

	return $interfaces;
}

function qualispip_declarer_tables_objets_sql($tables) {

	$tables['spip_qualispip_audits'] = [
		'texte_objets' => 'qualispip:qualispip_audits_titre',
		'texte_objet' => 'qualispip:qualispip_audit_titre',
		'texte_modifier' => 'qualispip:icone_modifier_audit',
		'texte_creer' => 'qualispip:icone_creer_audit',
		'info_aucun_objet' => 'qualispip:info_aucun_audit',
		'principale' => 'oui',
		'field' => [
			'id_audit' => 'bigint(21) NOT NULL AUTO_INCREMENT',
			'titre' => 'varchar(255) NOT NULL DEFAULT ""',
			'description' => 'text DEFAULT NULL',
			'statut' => 'varchar(32) NOT NULL DEFAULT "brouillon"',
			'portee_type' => 'varchar(64) NOT NULL DEFAULT ""',
			'portee_config' => 'longtext DEFAULT NULL',
			'date_creation' => 'datetime NOT NULL DEFAULT "0000-00-00 00:00:00"',
			'date_lancement' => 'datetime NOT NULL DEFAULT "0000-00-00 00:00:00"',
			'date_fin' => 'datetime NOT NULL DEFAULT "0000-00-00 00:00:00"',
			'id_auteur' => 'bigint(21) NOT NULL DEFAULT 0',
			'version_plugin' => 'varchar(32) NOT NULL DEFAULT ""',
			'version_referentiels' => 'varchar(64) NOT NULL DEFAULT ""',
			'score_global' => 'decimal(5,2) NOT NULL DEFAULT 0',
			'score_qualite' => 'decimal(5,2) NOT NULL DEFAULT 0',
			'score_seo' => 'decimal(5,2) NOT NULL DEFAULT 0',
			'score_accessibilite' => 'decimal(5,2) NOT NULL DEFAULT 0',
			'score_hygiene' => 'decimal(5,2) NOT NULL DEFAULT 0',
			'nb_urls_total' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_pages_analysees' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_resultats' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_ok' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_warning' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_ko' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_na' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_error' => 'int unsigned NOT NULL DEFAULT 0',
			'duree_ms' => 'bigint unsigned NOT NULL DEFAULT 0',
			'memoire_pic_ko' => 'int unsigned NOT NULL DEFAULT 0',
			'log_resume' => 'longtext DEFAULT NULL',
			'config_snapshot' => 'longtext DEFAULT NULL',
			'referentiels_snapshot' => 'longtext DEFAULT NULL'
		],
		'key' => [
			'PRIMARY KEY' => 'id_audit',
			'KEY statut' => 'statut',
			'KEY date_creation' => 'date_creation',
			'KEY date_lancement' => 'date_lancement',
			'KEY id_auteur' => 'id_auteur',
		],
		'date' => 'date_creation',
		'champs_editables' => ['titre', 'description', 'statut'],
		'champs_versionnes' => [],
		'rechercher_champs' => ['titre' => 8, 'description' => 4],
		'tables_jointures' => [],
	];

	$tables['spip_qualispip_pages'] = [
		'field' => [
			'id_page' => 'bigint(21) NOT NULL AUTO_INCREMENT',
			'id_audit' => 'bigint(21) NOT NULL DEFAULT 0',
			'url' => 'text NOT NULL',
			'hash_url' => 'char(40) NOT NULL DEFAULT ""',
			'url_normalisee' => 'text NOT NULL',
			'url_canonique' => 'text DEFAULT NULL',
			'source_decouverte' => 'varchar(255) NOT NULL DEFAULT ""',
			'objet' => 'varchar(64) NOT NULL DEFAULT ""',
			'id_objet' => 'bigint(21) NOT NULL DEFAULT 0',
			'titre_page' => 'text DEFAULT NULL',
			'type_ressource' => 'varchar(32) NOT NULL DEFAULT "html"',
			'code_http' => 'smallint unsigned NOT NULL DEFAULT 0',
			'redirect_to' => 'text DEFAULT NULL',
			'temps_reponse_ms' => 'int unsigned NOT NULL DEFAULT 0',
			'taille_octets' => 'bigint unsigned NOT NULL DEFAULT 0',
			'langue' => 'varchar(16) NOT NULL DEFAULT ""',
			'meta_robots' => 'varchar(255) NOT NULL DEFAULT ""',
			'canonical_detectee' => 'text DEFAULT NULL',
			'h1' => 'text DEFAULT NULL',
			'nb_h1' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_h2' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_h3' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_images' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_images_sans_alt' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_liens_internes' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_liens_externes' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_liens_casses' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_formulaires' => 'int unsigned NOT NULL DEFAULT 0',
			'nb_champs_sans_label' => 'int unsigned NOT NULL DEFAULT 0',
			'score_page' => 'decimal(5,2) NOT NULL DEFAULT 0',
			'score_qualite' => 'decimal(5,2) NOT NULL DEFAULT 0',
			'score_seo' => 'decimal(5,2) NOT NULL DEFAULT 0',
			'score_accessibilite' => 'decimal(5,2) NOT NULL DEFAULT 0',
			'score_hygiene' => 'decimal(5,2) NOT NULL DEFAULT 0',
			'statut_analyse' => 'varchar(32) NOT NULL DEFAULT "a_traiter"',
			'resume_erreurs' => 'text DEFAULT NULL',
			'donnees_json' => 'longtext DEFAULT NULL'
		],
		'key' => [
			'PRIMARY KEY' => 'id_page',
			'KEY id_audit' => 'id_audit',
			'KEY code_http' => 'code_http',
			'KEY statut_analyse' => 'statut_analyse',
			'KEY hash_url' => 'hash_url',
			'KEY id_audit_hash_url' => 'id_audit,hash_url'
		],
	];

	$tables['spip_qualispip_resultats'] = [
		'field' => [
			'id_resultat' => 'bigint(21) NOT NULL AUTO_INCREMENT',
			'id_audit' => 'bigint(21) NOT NULL DEFAULT 0',
			'id_page' => 'bigint(21) NOT NULL DEFAULT 0',
			'code_regle' => 'varchar(64) NOT NULL DEFAULT ""',
			'referentiel' => 'varchar(64) NOT NULL DEFAULT ""',
			'niveau' => 'varchar(32) NOT NULL DEFAULT ""',
			'etat' => 'varchar(16) NOT NULL DEFAULT ""',
			'poids' => 'decimal(8,2) NOT NULL DEFAULT 0',
			'score_obtenu' => 'decimal(8,2) NOT NULL DEFAULT 0',
			'message_court' => 'text DEFAULT NULL',
			'message_detaille' => 'longtext DEFAULT NULL',
			'recommandation' => 'longtext DEFAULT NULL',
			'valeur_mesuree' => 'text DEFAULT NULL',
			'details_json' => 'longtext DEFAULT NULL',
			'date_evaluation' => 'datetime NOT NULL DEFAULT "0000-00-00 00:00:00"'
		],
		'key' => [
			'PRIMARY KEY' => 'id_resultat',
			'KEY id_audit' => 'id_audit',
			'KEY id_page' => 'id_page',
			'KEY code_regle' => 'code_regle',
			'KEY referentiel' => 'referentiel',
			'KEY etat' => 'etat',
			'KEY niveau' => 'niveau'
		],
	];

	return $tables;
}

function qualispip_declarer_tables_auxiliaires($tables) {
	$tables['spip_qualispip_regles'] = [
		'field' => [
			'id_regle' => 'bigint(21) NOT NULL AUTO_INCREMENT',
			'code' => 'varchar(64) NOT NULL DEFAULT ""',
			'referentiel' => 'varchar(64) NOT NULL DEFAULT ""',
			'titre' => 'varchar(255) NOT NULL DEFAULT ""',
			'description' => 'longtext DEFAULT NULL',
			'objectif' => 'text DEFAULT NULL',
			'niveau' => 'varchar(32) NOT NULL DEFAULT ""',
			'poids' => 'decimal(8,2) NOT NULL DEFAULT 0',
			'methode' => 'varchar(128) NOT NULL DEFAULT ""',
			'parametres_json' => 'longtext DEFAULT NULL',
			'actif' => 'tinyint unsigned NOT NULL DEFAULT 1',
			'version_regle' => 'varchar(32) NOT NULL DEFAULT ""',
			'origine' => 'varchar(64) NOT NULL DEFAULT ""',
			'date_maj' => 'datetime NOT NULL DEFAULT "0000-00-00 00:00:00"'
		],
		'key' => [
			'PRIMARY KEY' => 'id_regle',
			'UNIQUE KEY code' => 'code',
			'KEY referentiel' => 'referentiel',
			'KEY actif' => 'actif',
			'KEY niveau' => 'niveau'
		]
	];

	$tables['spip_qualispip_runs'] = [
		'field' => [
			'id_run' => 'bigint(21) NOT NULL AUTO_INCREMENT',
			'id_audit' => 'bigint(21) NOT NULL DEFAULT 0',
			'phase' => 'varchar(64) NOT NULL DEFAULT ""',
			'statut' => 'varchar(32) NOT NULL DEFAULT ""',
			'message' => 'text DEFAULT NULL',
			'contexte_json' => 'longtext DEFAULT NULL',
			'date_debut' => 'datetime NOT NULL DEFAULT "0000-00-00 00:00:00"',
			'date_fin' => 'datetime NOT NULL DEFAULT "0000-00-00 00:00:00"',
			'duree_ms' => 'bigint unsigned NOT NULL DEFAULT 0'
		],
		'key' => [
			'PRIMARY KEY' => 'id_run',
			'KEY id_audit' => 'id_audit',
			'KEY phase' => 'phase',
			'KEY statut' => 'statut'
		]
	];

	$tables['spip_qualispip_exports'] = [
		'field' => [
			'id_export' => 'bigint(21) NOT NULL',
			'id_audit' => 'bigint(21) NOT NULL DEFAULT 0',
			'format' => 'varchar(16) NOT NULL DEFAULT ""',
			'fichier' => 'text DEFAULT NULL',
			'date_export' => 'datetime NOT NULL DEFAULT "0000-00-00 00:00:00"',
			'id_auteur' => 'bigint(21) NOT NULL DEFAULT 0',
			'meta_json' => 'longtext DEFAULT NULL'
		],
		'key' => [
			'PRIMARY KEY' => 'id_export',
			'KEY id_audit' => 'id_audit',
			'KEY format' => 'format',
			'KEY date_export' => 'date_export'
		]
	];

	return $tables;
}
