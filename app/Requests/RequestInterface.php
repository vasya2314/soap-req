<?php

namespace GS\Lib\Requests;

interface RequestInterface
{
    public static function store(): self;
    public function call(string $methodName): self;
    public function getResponse(): ?object;
    public function getRequest(): ?object;
    public function getResponseAsArray(): ?array;
}