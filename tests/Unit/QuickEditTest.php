<?php
/**
 * Regression tests for the QuickEdit service.
 *
 * History: v1.3.4 and v1.3.5 shipped `SaltusQuickEdit` declaring a namespace
 * outside the package's PSR-4 root (`Saltus\WP\Plugin\InteractiveGlobes\...`),
 * with a matching bad `use` for `Processable`. Every model with `quick_edit`
 * enabled died with "Class not found" on activation. The 1.3.x line had no
 * test suite at all, so nothing caught it before release.
 *
 * These tests assert the class is resolvable through the autoloader, which is
 * exactly what failed. They would have failed on v1.3.5.
 *
 * @package Saltus/WP/Framework
 */

declare( strict_types=1 );

namespace Saltus\WP\Framework\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Saltus\WP\Framework\Features\QuickEdit\QuickEdit;
use Saltus\WP\Framework\Features\QuickEdit\SaltusQuickEdit;
use Saltus\WP\Framework\Infrastructure\Service\Processable;

/**
 * @covers \Saltus\WP\Framework\Features\QuickEdit\SaltusQuickEdit
 * @covers \Saltus\WP\Framework\Features\QuickEdit\QuickEdit
 */
final class QuickEditTest extends TestCase {

	/**
	 * The defect was that this class could not be autoloaded at all. Asserting
	 * the FQCN resolves is the direct regression guard.
	 */
	public function test_saltus_quick_edit_class_is_autoloadable(): void {
		$this->assertTrue(
			class_exists( SaltusQuickEdit::class ),
			'SaltusQuickEdit must be autoloadable from the package PSR-4 root'
		);
	}

	/**
	 * The broken file's namespace placed it outside `Saltus\WP\Framework\`, so
	 * the framework could never find it. Pin the namespace.
	 */
	public function test_class_declares_framework_namespace(): void {
		$reflection = new \ReflectionClass( SaltusQuickEdit::class );

		$this->assertSame(
			'Saltus\\WP\\Framework\\Features\\QuickEdit',
			$reflection->getNamespaceName()
		);
	}

	/**
	 * The bad `use` statement meant the interface could not resolve either, so
	 * the class could not even be declared. Asserting the contract holds covers
	 * both halves of the defect.
	 */
	public function test_class_implements_processable(): void {
		$this->assertTrue(
			is_subclass_of( SaltusQuickEdit::class, Processable::class )
		);
	}

	/**
	 * `QuickEdit::make()` is the path the service container takes. It performed
	 * `new SaltusQuickEdit()` against the unresolvable class name.
	 */
	public function test_factory_returns_instantiated_service(): void {
		$service = QuickEdit::make( 'book', array(), array( 'book_featured' => array() ) );

		$this->assertInstanceOf( SaltusQuickEdit::class, $service );
	}

	/**
	 * A field with no `column_name` falls back to its meta key, and one without a
	 * `title` falls back to a capitalised key. `quick_edit_custom_box` matches on
	 * `column_name`, so this mapping is what makes a field render at all.
	 */
	public function test_constructor_normalises_field_definitions(): void {
		$service = new SaltusQuickEdit(
			'book',
			array(
				'book_featured' => array(),
				'book_note'     => array(
					'column_name' => 'note',
					'title'       => 'Note',
				),
			)
		);

		$fields = $this->read_private( $service, 'fields' );

		$this->assertSame(
			array(
				'meta_key'    => 'book_featured',
				'column_name' => 'book_featured',
				'title'       => 'Book_featured',
			),
			$fields['book_featured']
		);
		$this->assertSame(
			array(
				'meta_key'    => 'book_note',
				'column_name' => 'note',
				'title'       => 'Note',
			),
			$fields['book_note']
		);
	}

	/**
	 * An empty args array is the `'quick_edit' => true` case after ModelFactory
	 * casts it. The service must construct rather than fatal, even though it then
	 * registers no fields — that inertness is documented in the build standard.
	 */
	public function test_constructs_with_empty_fields(): void {
		$service = new SaltusQuickEdit( 'book', array() );

		$this->assertSame( array(), $this->read_private( $service, 'fields' ) );
	}

	/**
	 * `is_needed()` gates the service to admin requests.
	 */
	public function test_is_needed_true_in_admin(): void {
		$this->assertTrue( QuickEdit::is_needed() );
	}

	/**
	 * Read a private property without touching the class under test.
	 *
	 * `ReflectionProperty::setAccessible()` is a no-op from PHP 8.1 and deprecated
	 * in 8.5, while the 1.3.x floor is still `>=7.4` — so call it only where the
	 * engine still requires it.
	 *
	 * @param object $object   Instance to read from.
	 * @param string $property Property name.
	 *
	 * @return mixed
	 */
	private function read_private( object $object, string $property ) {
		$reflection = new \ReflectionProperty( $object, $property );
		if ( PHP_VERSION_ID < 80100 ) {
			$reflection->setAccessible( true );
		}

		return $reflection->getValue( $object );
	}
}
