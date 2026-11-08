<?php

namespace Bug15681ClassConstant;

class Foo
{

	public const FOO = 1;

	public const BAR = 2;

}

class Other
{

}

class Test
{

	public function doTest(?Foo $nullable, Foo $nonNullable): void
	{
		$nullable::FOO;
		$nullable::BAR;
		$nonNullable::FOO;
		Foo::FOO;
		$nullable::class;
		$nonNullable::class;
	}

	/**
	 * @param Foo|false $orFalse
	 * @param class-string<Foo>|null $classString
	 * @param Foo|Other|null $withOther
	 */
	public function doUnions($orFalse, ?string $classString, $withOther): void
	{
		$orFalse::FOO;
		$orFalse::BAR;
		$classString::FOO;
		$classString::BAR;
		$withOther::FOO;
	}

	public function doConstantString(): void
	{
		$name = 'Bug15681ClassConstant\Foo';
		$name::FOO;
		$name::BAR;
	}

}
