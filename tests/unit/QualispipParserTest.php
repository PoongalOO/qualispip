<?php

use PHPUnit\Framework\TestCase;

class QualispipParserTest extends TestCase
{
	public function test_parser_detecte_title_h1_et_lang()
	{
		include_spip('inc/qualispip_service_parser');

		$html = <<<HTML
<!doctype html>
<html lang="fr">
<head>
	<title>Page de test</title>
	<meta name="description" content="Description de test">
</head>
<body>
	<h1>Titre principal</h1>
	<img src="test.jpg" alt="Illustration">
</body>
</html>
HTML;

		$signaux = qualispip_parser_html($html, 'https://exemple.test/');

		$this->assertEquals('Page de test', $signaux['title']);
		$this->assertEquals('fr', $signaux['lang']);
		$this->assertEquals(1, $signaux['nb_h1']);
		$this->assertEquals(1, $signaux['nb_images']);
		$this->assertEquals(0, $signaux['nb_images_sans_alt']);
	}
}
