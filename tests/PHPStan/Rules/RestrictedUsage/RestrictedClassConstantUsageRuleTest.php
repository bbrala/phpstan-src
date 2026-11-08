<?php declare(strict_types = 1);

namespace PHPStan\Rules\RestrictedUsage;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<RestrictedClassConstantUsageRule>
 */
class RestrictedClassConstantUsageRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		$reflectionProvider = self::createReflectionProvider();
		return new RestrictedClassConstantUsageRule(
			self::getContainer()->getExtensionsCollection(RestrictedClassConstantUsageExtension::class),
			$reflectionProvider,
		);
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/restricted-class-constant.php'], [
			[
				'Cannot access FOO',
				17,
			],
		]);
	}

	public function testBug15681(): void
	{
		$this->analyse([__DIR__ . '/data/bug-15681-class-constant.php'], [
			[
				'Cannot access FOO',
				24,
			],
			[
				'Cannot access FOO',
				26,
			],
			[
				'Cannot access FOO',
				27,
			],
			[
				'Cannot access FOO',
				39,
			],
			[
				'Cannot access FOO',
				41,
			],
			[
				'Cannot access FOO',
				43,
			],
			[
				'Cannot access FOO',
				49,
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
