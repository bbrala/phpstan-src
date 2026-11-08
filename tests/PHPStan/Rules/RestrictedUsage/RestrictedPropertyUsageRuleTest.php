<?php declare(strict_types = 1);

namespace PHPStan\Rules\RestrictedUsage;

use PHPStan\Rules\Rule as TRule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<RestrictedPropertyUsageRule>
 */
class RestrictedPropertyUsageRuleTest extends RuleTestCase
{

	protected function getRule(): TRule
	{
		return new RestrictedPropertyUsageRule(
			self::getContainer()->getExtensionsCollection(RestrictedPropertyUsageExtension::class),
			self::createReflectionProvider(),
		);
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/restricted-property.php'], [
			[
				'Cannot access $foo',
				17,
			],
		]);
	}

	public function testBug15681(): void
	{
		$this->analyse([__DIR__ . '/data/bug-15681-property.php'], [
			[
				'Cannot access $foo',
				29,
			],
			[
				'Cannot access $foo',
				31,
			],
			[
				'Cannot access $foo',
				32,
			],
			[
				'Cannot access $foo',
				43,
			],
			[
				'Cannot access $foo',
				45,
			],
			[
				'Cannot access $foo',
				46,
			],
			[
				'Cannot access $foo',
				46,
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
