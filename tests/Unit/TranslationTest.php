<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class TranslationTest extends TestCase
{
    public function test_all_locales_have_the_same_interface_keys(): void
    {
        foreach (['site', 'contact', 'home'] as $file) {
            $en = require __DIR__."/../../lang/en/$file.php";
            foreach (['pt', 'de', 'fr'] as $locale) {
                $translation = require __DIR__."/../../lang/$locale/$file.php";
                $this->assertSame(array_keys($en), array_keys($translation));
            }
        }
    }
}
