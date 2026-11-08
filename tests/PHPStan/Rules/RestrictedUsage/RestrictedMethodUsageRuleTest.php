<?php declare(strict_types = 1);

namespace PHPStan\Rules\RestrictedUsage;

use PHPStan\Rules\Rule as TRule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<RestrictedMethodUsageRule>
 */
class RestrictedMethodUsageRuleTest extends RuleTestCase
{

	protected function getRule(): TRule
	{
		return new RestrictedMethodUsageRule(
			self::getContainer()->getExtensionsCollection(RestrictedMethodUsageExtension::class),
			self::createReflectionProvider(),
		);
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/restricted-method.php'], [
			[
				'Cannot call doFoo',
				13,
			],
		]);
	}

	public function testBug15681(): void
	{
		$this->analyse([__DIR__ . '/data/bug-15681-method.php'], [
			[
				'Cannot call doFoo',
				35,
			],
			[
				'Cannot call doFoo',
				37,
			],
			[
				'Cannot call doFoo',
				38,
			],
			[
				'Cannot call doFoo',
				50,
			],
			[
				'Cannot call doFoo',
				52,
			],
			[
				'Cannot call doFoo',
				53,
			],
			[
				'Cannot call doFoo',
				53,
			],
			[
				'Cannot call doFoo',
				54,
			],
			[
				'Cannot call doFoo',
				55,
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
