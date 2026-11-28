<?php
/**
 * PHPUnit bootstrap.
 *
 * The 1.3.x line has no WordPress test library and no Brain Monkey, so the unit
 * tests here run against a handful of WordPress function stubs declared in
 * tests/stubs.php. Every stub is a no-op that returns a sane default; tests that
 * need different behaviour redeclare nothing and instead assert on what the code
 * under test returns.
 *
 * @package Saltus/WP/Framework
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/stubs.php';
