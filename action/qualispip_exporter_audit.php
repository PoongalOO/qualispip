<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function action_qualispip_exporter_audit_dist() {
	$securiser_action = charger_fonction('securiser_action', 'inc');
	$arg = $securiser_action();

	list($id_audit, $format) = array_pad(explode('-', $arg, 2), 2, null);

	$id_audit = (int) $id_audit;
	$format = (string) $format;

	include_spip('inc/qualispip_service_export');

	switch ($format) {
		case 'json':
			$fichier = qualispip_exporter_audit_json($id_audit);
			break;
		case 'md':
			$fichier = qualispip_exporter_audit_markdown($id_audit);
			break;
		case 'csv':
		default:
			$fichier = qualispip_exporter_audit_csv($id_audit);
			break;
	}

	if ($fichier && file_exists($fichier)) {
		Header('Content-Type: application/octet-stream');
		Header('Content-Disposition: attachment; filename="' . basename($fichier) . '"');
		readfile($fichier);
		exit;
	}
}
