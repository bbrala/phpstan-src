<?php

namespace Bug15681Method;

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
		$nullable->doFoo();
		$nullable->doBar();
		$nonNullable->doFoo();
		$stack->getCurrent()->doFoo();
		$stack->getCurrent()->doBar();
	}

}
