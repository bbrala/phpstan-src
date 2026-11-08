<?php

namespace Bug15681Property;

class Foo
{

	public int $foo = 1;

	public int $bar = 2;

}

class Stack
{

	public function getCurrent(): ?Foo
	{
		return null;
	}

}

class Test
{

	public function doTest(?Foo $nullable, Foo $nonNullable, Stack $stack): void
	{
		$nullable->foo;
		$nullable->bar;
		$nonNullable->foo;
		$stack->getCurrent()->foo;
		$stack->getCurrent()->bar;
	}

	/**
	 * @param Foo|false $orFalse
	 * @param Foo|int|null $orIntOrNull
	 * @param Foo|Bar|string $fooBarString
	 */
	public function doUnions($orFalse, $orIntOrNull, $fooBarString, ?Foo $nullable): void
	{
		$orFalse->foo;
		$orFalse->bar;
		$orIntOrNull->foo;
		$fooBarString->foo;
		$nullable?->foo;
	}

}

class Bar
{

	public int $foo = 1;

}
