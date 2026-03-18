<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_lancer_audit_complet($id_audit) {
	include_spip('base/abstract_sql');
	include_spip('inc/qualispip_service_crawler');
	include_spip('inc/qualispip_service_fetcher');
	include_spip('inc/qualispip_service_parser');
	include_spip('inc/qualispip_service_rules');
	include_spip('inc/qualispip_service_scoring');
	include_spip('inc/qualispip_referentiels');
	include_spip('inc/qualispip_service_runlog');
	include_spip('inc/qualispip_service_lock');

	$cle_lock = qualispip_lock_cle_audit($id_audit);

	if (!qualispip_lock_acquerir($cle_lock, 7200)) {
		qualispip_runlog_error($id_audit, 'lock', 'Audit déjà en cours ou verrou actif.');
		return false;
	}

	$debut_global = microtime(true);

	try {
		$audit = sql_fetsel('*', 'spip_qualispip_audits', 'id_audit=' . (int) $id_audit);
		if (!$audit) {
			qualispip_runlog_error($id_audit, 'bootstrap', 'Audit introuvable.');
			qualispip_lock_liberer($cle_lock);
			return false;
		}

		$config = json_decode($audit['portee_config'] ?? '{}', true);
		if (!is_array($config)) {
			$config = [];
		}

		$id_run_boot = qualispip_runlog_demarrer($id_audit, 'bootstrap', 'Initialisation audit');
		sql_updateq('spip_qualispip_audits', [
			'statut' => 'en_cours',
			'date_lancement' => date('Y-m-d H:i:s'),
		], 'id_audit=' . (int) $id_audit);
		qualispip_runlog_terminer($id_run_boot, 'ok', 'Audit initialisé');

		$id_run_rules = qualispip_runlog_demarrer($id_audit, 'rules', 'Chargement des règles');
		$regles = qualispip_lister_regles_actives();
		qualispip_runlog_terminer($id_run_rules, 'ok', 'Règles chargées', ['nb_regles' => count($regles)]);

		$id_run_crawl = qualispip_runlog_demarrer($id_audit, 'crawl', 'Construction de la liste d’URLs');
		$urls = qualispip_construire_liste_urls($config);
		qualispip_runlog_terminer($id_run_crawl, 'ok', 'URLs construites', ['nb_urls' => count($urls)]);

		$score_global_resultats = [];
		$nb_pages = 0;

		foreach ($urls as $url) {
			$fetch = qualispip_fetch_url($url, [
				'timeout' => (int) ($config['timeout'] ?? 10),
			]);

			$body = $fetch['body'] ?? '';
			$signaux = qualispip_parser_html($body, $url);

			$liens_casses = 0;
			if (!empty($signaux['liens_internes']) && is_array($signaux['liens_internes'])) {
				foreach ($signaux['liens_internes'] as $url_lien) {
					$test = qualispip_tester_url_simple($url_lien, 5);
					if (empty($test['ok'])) {
						$liens_casses++;
					}
				}
			}
			$signaux['nb_liens_casses'] = $liens_casses;

			$id_page = sql_insertq('spip_qualispip_pages', [
				'id_audit' => (int) $id_audit,
				'url' => $url,
				'hash_url' => sha1($url),
				'url_normalisee' => qualispip_normaliser_url($url),
				'url_canonique' => $signaux['canonical'] ?? '',
				'titre_page' => $signaux['title'] ?? '',
				'type_ressource' => (str_contains(strtolower((string) ($fetch['content_type'] ?? '')), 'text/html') ? 'html' : 'autre'),
				'code_http' => (int) ($fetch['code_http'] ?? 0),
				'redirect_to' => $fetch['redirect_to'] ?? '',
				'temps_reponse_ms' => (int) ($fetch['temps_reponse_ms'] ?? 0),
				'taille_octets' => (int) ($fetch['taille_octets'] ?? 0),
				'langue' => $signaux['lang'] ?? '',
				'canonical_detectee' => $signaux['canonical'] ?? '',
				'h1' => $signaux['h1'] ?? '',
				'nb_h1' => (int) ($signaux['nb_h1'] ?? 0),
				'nb_h2' => (int) ($signaux['nb_h2'] ?? 0),
				'nb_h3' => (int) ($signaux['nb_h3'] ?? 0),
				'nb_images' => (int) ($signaux['nb_images'] ?? 0),
				'nb_images_sans_alt' => (int) ($signaux['nb_images_sans_alt'] ?? 0),
				'nb_liens_internes' => (int) ($signaux['nb_liens_internes'] ?? 0),
				'nb_liens_externes' => (int) ($signaux['nb_liens_externes'] ?? 0),
				'nb_liens_casses' => (int) ($signaux['nb_liens_casses'] ?? 0),
				'nb_formulaires' => (int) ($signaux['nb_formulaires'] ?? 0),
				'nb_champs_sans_label' => (int) ($signaux['nb_champs_sans_label'] ?? 0),
				'statut_analyse' => 'analysee',
				'donnees_json' => json_encode($signaux, JSON_UNESCAPED_UNICODE),
			]);

			$resultats = qualispip_evaluer_regles_sur_page($signaux, $regles);

			foreach ($resultats as $resultat) {
				$score_item = qualispip_score_etat($resultat['etat'], $resultat['poids']);
				$resultat['score_obtenu'] = ($score_item === null) ? 0 : $score_item;
				$resultat['id_audit'] = (int) $id_audit;
				$resultat['id_page'] = (int) $id_page;
				$resultat['date_evaluation'] = date('Y-m-d H:i:s');

				sql_insertq('spip_qualispip_resultats', $resultat);
				$score_global_resultats[] = $resultat;
			}

			$score_page = qualispip_calculer_score_depuis_resultats($resultats);
			$scores_ref_page = qualispip_calculer_scores_par_referentiel($resultats);

			sql_updateq('spip_qualispip_pages', [
				'score_page' => $score_page['note'],
				'score_qualite' => (float) ($scores_ref_page['qualite']['note'] ?? 0),
				'score_seo' => (float) ($scores_ref_page['seo']['note'] ?? 0),
				'score_accessibilite' => (float) ($scores_ref_page['accessibilite_auto']['note'] ?? 0),
				'score_hygiene' => (float) ($scores_ref_page['hygiene_editoriale']['note'] ?? 0),
			], 'id_page=' . (int) $id_page);

			$nb_pages++;
		}

		$score_global = qualispip_calculer_score_depuis_resultats($score_global_resultats);
		$scores_ref = qualispip_calculer_scores_par_referentiel($score_global_resultats);

		sql_updateq('spip_qualispip_audits', [
			'statut' => 'termine',
			'date_fin' => date('Y-m-d H:i:s'),
			'score_global' => $score_global['note'],
			'score_qualite' => (float) ($scores_ref['qualite']['note'] ?? 0),
			'score_seo' => (float) ($scores_ref['seo']['note'] ?? 0),
			'score_accessibilite' => (float) ($scores_ref['accessibilite_auto']['note'] ?? 0),
			'score_hygiene' => (float) ($scores_ref['hygiene_editoriale']['note'] ?? 0),
			'nb_urls_total' => count($urls),
			'nb_pages_analysees' => $nb_pages,
			'nb_resultats' => count($score_global_resultats),
			'nb_ok' => $score_global['stats']['ok'],
			'nb_warning' => $score_global['stats']['warning'],
			'nb_ko' => $score_global['stats']['ko'],
			'nb_na' => $score_global['stats']['na'],
			'nb_error' => $score_global['stats']['error'],
			'duree_ms' => (int) round((microtime(true) - $debut_global) * 1000),
			'memoire_pic_ko' => (int) round(memory_get_peak_usage(true) / 1024),
		], 'id_audit=' . (int) $id_audit);

		qualispip_runlog_info($id_audit, 'finalisation', 'Audit terminé', [
			'nb_pages' => $nb_pages,
			'nb_resultats' => count($score_global_resultats),
			'score_global' => $score_global['note'],
		]);

		qualispip_lock_liberer($cle_lock);
		return true;

	} catch (Exception $e) {
		sql_updateq('spip_qualispip_audits', [
			'statut' => 'termine_erreur',
			'date_fin' => date('Y-m-d H:i:s'),
			'log_resume' => $e->getMessage(),
		], 'id_audit=' . (int) $id_audit);

		qualispip_runlog_error($id_audit, 'exception', $e->getMessage());
		qualispip_lock_liberer($cle_lock);
		return false;
	}
}
