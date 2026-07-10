<?php

class ArticlesTest extends PHPUnit_Framework_TestCase {
	// load_parameters() only sets $sql_article_titles/$sql_article_ids when
	// the corresponding query param is present, so a value set by one test
	// otherwise leaks into the next via PHP's global scope.
	public function setUp(): void {
		// global $x; unset($x); only drops the local binding, not the
		// actual global value — must go through $GLOBALS to clear it.
		unset($GLOBALS['sql_article_titles'], $GLOBALS['sql_article_ids']);
	}

	public function testQueryByTitle() {
		load_parameters(array(
			'article_titles' => array("'Main_Page'", "'Straße'", "'Ch'ol'"),
		));
		$expected = "
            SELECT page_id, page_title, page_namespace, page_is_redirect FROM page
            WHERE page_title IN ('Main_Page','Straße','Ch\'ol')
            AND page_namespace IN (0,1,2,3,4,5,10,11,118,119)
        ";

		$query = make_articles_query();
		$this->assertEquals(strip($expected), strip($query));
	}

	public function testQueryById() {
		load_parameters(array(
			'article_ids' => array(1, 3, 7),
		));
		$expected = "
            SELECT page_id, page_title, page_namespace, page_is_redirect FROM page
            WHERE page_id IN ('1','3','7')
            AND page_namespace IN (0,1,2,3,4,5,10,11,118,119)
        ";

		$query = make_articles_query();
		$this->assertEquals(strip($expected), strip($query));
	}
}
