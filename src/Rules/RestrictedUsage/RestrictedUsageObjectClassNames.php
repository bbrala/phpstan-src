<?php declare(strict_types = 1);

namespace PHPStan\Rules\RestrictedUsage;

use PHPStan\Type\Type;
use PHPStan\Type\UnionType;
use function array_values;

final class RestrictedUsageObjectClassNames
{

	/**
	 * Class names of the members of the type, so that the object part of a union
	 * is still checked when it is combined with null, false, string, ...
	 * Members without a class name contribute nothing.
	 *
	 * Iterates the members directly instead of intersecting with `object`,
	 * as this runs for every method call and property fetch.
	 *
	 * @return list<string>
	 */
	public static function get(Type $type): array
	{
		$members = $type instanceof UnionType ? $type->getTypes() : [$type];

		$classNames = [];
		foreach ($members as $member) {
			foreach ($member->getObjectClassNames() as $className) {
				$classNames[$className] = $className;
			}
		}

		return array_values($classNames);
	}

}
