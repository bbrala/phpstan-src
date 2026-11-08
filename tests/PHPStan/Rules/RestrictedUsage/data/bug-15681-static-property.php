<?php

namespace Bug15681StaticProperty;

class Foo
{

	public static int $foo = 1;

	public static int $bar = 2;

}

class Other
{

}

class Test
{

	public function doTest(?Foo $nullable, Foo $nonNullable): void
	{
		$nullable::$foo;
		$nullable::$bar;
		$nonNullable::$foo;
		Foo::$foo;
	}

	/**
	 * @param Foo|false $orFalse
	 * @param class-string<Foo>|null $classString
	 * @param Foo|Other|null $withOther
	 */
	public function doUnions($orFalse, ?string $classString, $withOther): void
	{
		$orFalse::$foo;
		$orFalse::$bar;
		$classString::$foo;
		$classString::$bar;
		$withOther::$foo;
	}

	public function doConstantString(): void
	{
		$name = 'Bug15681StaticProperty\Foo';
		$name::$foo;
		$name::$bar;
	}

}
