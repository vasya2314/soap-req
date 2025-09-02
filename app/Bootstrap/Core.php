<?php

namespace GS\Lib\Bootstrap;

use Dotenv\Dotenv;

class Core
{
    protected static ?self $instance = null;

    public static function getInstance(): self
    {
         if (is_null(self::$instance)) self::$instance = new self;

         return self::$instance;
    }

    public static function init(): void
    {
        $self = self::getInstance();

        $self->loadEnvironment();
    }

    private function loadEnvironment(): void
    {
        $dotenv = Dotenv::createImmutable(PACKAGE_DIR);
        $dotenv->safeLoad();
    }
}