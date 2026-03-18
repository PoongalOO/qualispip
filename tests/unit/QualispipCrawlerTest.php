<?php

use PHPUnit\Framework\TestCase;

class QualispipCrawlerTest extends TestCase
{
	public function test_normalisation_url()
	{
		include_spip('inc/qualispip_service_crawler');

		$url = qualispip_normaliser_url('https://exemple.test/chemin/page#ancre');
		$this->assertEquals('https://exemple.test/chemin/page', $url);
	}
}
