<?php // lint >= 8.1

namespace Bug15681StaticMethodCallable;

class Foo
{

	public static function doFoo(): void
	{

	}

	public static function doBar(): void
	{

	}

}

class Other
{

}

class Test
{

	public function doTest(?Foo $nullable, Foo $nonNullable): void
	{
		$nullable::doFoo(...);
		$nullable::doBar(...);
		$nonNullable::doFoo(...);
		Foo::doFoo(...);
	}

	/**
	 * @param Foo|false $orFalse
	 * @param class-string<Foo>|null $classString
	 * @param Foo|Other|null $withOther
	 */
	public function doUnions($orFalse, ?string $classString, $withOther): void
	{
		$orFalse::doFoo(...);
		$orFalse::doBar(...);
		$classString::doFoo(...);
		$classString::doBar(...);
		$withOther::doFoo(...);
	}

	public function doConstantString(): void
	{
		$name = 'Bug15681StaticMethodCallable\Foo';
		$name::doFoo(...);
		$name::doBar(...);
	}

}
