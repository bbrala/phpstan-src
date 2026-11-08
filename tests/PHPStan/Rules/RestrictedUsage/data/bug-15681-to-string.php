<?php

namespace Bug15681ToString;

class Foo
{

	public function __toString(): string
	{
		return 'foo';
	}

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
		(string) $nullable;
		(string) $nonNullable;
		(string) $stack->getCurrent();
	}

	/**
	 * @param Foo|false $orFalse
	 * @param Foo|int|null $orIntOrNull
	 * @param Foo|Bar|string $fooBarString
	 */
	public function doUnions($orFalse, $orIntOrNull, $fooBarString): void
	{
		(string) $orFalse;
		(string) $orIntOrNull;
		(string) $fooBarString;
	}

}

class Bar
{

	public function __toString(): string
	{
		return 'bar';
	}

}
