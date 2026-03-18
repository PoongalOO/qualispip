<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	include_once dirname(__DIR__) . '/../../ecrire/inc_version.php';
}

include_spip('inc/autoriser');
include_spip('inc/headers');
include_spip('inc/qualispip_service_api');

if (!autoriser('qualispip', 'voir')) {
	http_status(403);
	header('Content-Type: application/json; charset=utf-8');
	echo json_encode([
		'ok' => false,
		'error' => 'Accès refusé'
	], JSON_UNESCAPED_UNICODE);
	exit;
}

$id_audit = (int) _request('id_audit');

if (!$id_audit) {
	http_status(400);
	header('Content-Type: application/json; charset=utf-8');
	echo json_encode([
		'ok' => false,
		'error' => 'Paramètre id_audit manquant'
	], JSON_UNESCAPED_UNICODE);
	exit;
}

$data = qualispip_api_get_audit($id_audit);

if (!$data) {
	http_status(404);
	header('Content-Type: application/json; charset=utf-8');
	echo json_encode([
		'ok' => false,
		'error' => 'Audit introuvable'
	], JSON_UNESCAPED_UNICODE);
	exit;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
	'ok' => true,
	'data' => $data
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;
