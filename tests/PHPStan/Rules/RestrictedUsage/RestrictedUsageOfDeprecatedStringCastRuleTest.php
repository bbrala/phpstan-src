<?php declare(strict_types = 1);

namespace PHPStan\Rules\RestrictedUsage;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<RestrictedUsageOfDeprecatedStringCastRule>
 */
class RestrictedUsageOfDeprecatedStringCastRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return new RestrictedUsageOfDeprecatedStringCastRule(
			self::getContainer()->getExtensionsCollection(RestrictedMethodUsageExtension::class),
			self::createReflectionProvider(),
		);
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/restricted-to-string.php'], [
			[
				'Cannot call __toString',
				11,
			],
		]);
	}

	public function testBug15681(): void
	{
		$this->analyse([__DIR__ . '/data/bug-15681-to-string.php'], [
			[
				'Cannot call __toString',
				30,
			],
			[
				'Cannot call __toString',
				31,
			],
			[
				'Cannot call __toString',
				32,
			],
			[
				'Cannot call __toString',
				42,
			],
			[
				'Cannot call __toString',
				43,
			],
			[
				'Cannot call __toString',
				44,
			],
			[
				'Cannot call __toString',
				44,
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
