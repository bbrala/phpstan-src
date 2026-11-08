<?php // lint >= 8.1

namespace Bug15681MethodCallable;

class Foo
{

	public function doFoo(): void
	{

	}

	public function doBar(): void
	{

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
		$nullable->doFoo(...);
		$nullable->doBar(...);
		$nonNullable->doFoo(...);
		$stack->getCurrent()->doFoo(...);
		$stack->getCurrent()->doBar(...);
	}

}
