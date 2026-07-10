<?php

// PHPUnit 6+ dropped the non-namespaced PHPUnit_Framework_TestCase alias that
// all the test classes in this repo still extend; keep the old name working
// under modern PHPUnit rather than rewriting every test class.
if (!class_exists('PHPUnit_Framework_TestCase')) {
	class_alias(\PHPUnit\Framework\TestCase::class, 'PHPUnit_Framework_TestCase');
}

// mysql_escape_string() was removed in PHP 7; addslashes is an equivalent
// stand-in for the ASCII-only strings these tests exercise.
if (!function_exists('mysql_escape_string')) {
	function mysql_escape_string($str) {
		return addslashes($str);
	}
}

require_once __DIR__ . '/../public_html/common.php';
require_once __DIR__ . '/../public_html/articles.php';
require_once __DIR__ . '/../public_html/revisions.php';
require_once __DIR__ . '/../public_html/edit_war_revisions.php';

class MockDbEscape {
	public function escape_string($str) {
		return mysql_escape_string($str);
	}
}

function strip($str) {
	return preg_replace('/^\s*$|^\s+/m', '', $str);
}

global $db;
$db = new MockDbEscape();
