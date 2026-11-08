<?php declare(strict_types = 1);

namespace PHPStan\Rules\RestrictedUsage;

use PHPStan\Rules\Rule as TRule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<RestrictedStaticPropertyUsageRule>
 */
class RestrictedStaticPropertyUsageRuleTest extends RuleTestCase
{

	protected function getRule(): TRule
	{
		$reflectionProvider = self::createReflectionProvider();
		return new RestrictedStaticPropertyUsageRule(
			self::getContainer()->getExtensionsCollection(RestrictedPropertyUsageExtension::class),
			$reflectionProvider,
		);
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/restricted-property.php'], [
			[
				'Cannot access $foo',
				34,
			],
		]);
	}

	public function testBug12951(): void
	{
		require_once __DIR__ . '/../InternalTag/data/bug-12951-define.php';
		$this->analyse([__DIR__ . '/../InternalTag/data/bug-12951-static-property.php'], [
			[
				'Access to static property $prop of internal class Bug12951Polyfill\NumberFormatter from outside its root namespace Bug12951Polyfill.',
				7,
			],
		]);
	}

	public function testBug15681(): void
	{
		$this->analyse([__DIR__ . '/data/bug-15681-static-property.php'], [
			[
				'Cannot access $foo',
				24,
			],
			[
				'Cannot access $foo',
				26,
			],
			[
				'Cannot access $foo',
				27,
			],
			[
				'Cannot access $foo',
				37,
			],
			[
				'Cannot access $foo',
				39,
			],
			[
				'Cannot access $foo',
				41,
			],
			[
				'Cannot access $foo',
				47,
			],
		]);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/restricted-usage.neon',
			...parent::getAdditionalConfigFiles(),
		];
	}

}
