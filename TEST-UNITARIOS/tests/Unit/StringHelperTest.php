<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class StringHelperTest extends TestCase
{
    private StringHelper $helper;

    protected function setUp(): void
    {
        $this->helper = new StringHelper();
    }

    #[DataProvider('truncateProvider')]
    public function testTruncateBehaviors(string $text, int $max, string $suffix, string $expected): void
    {
        $this->assertEquals($expected, $this->helper->truncate($text, $max, $suffix));
    }

    public static function truncateProvider(): array
    {
        return [
            'caso exitoso: texto corto'  => ['Hola', 10, '...', 'Hola'],
            'caso borde: limite exacto'  => ['Desarrollo', 10, '...', 'Desarrollo'],
            'caso exitoso: texto largo'  => ['Programando en PHP', 11, '...', 'Programando...'],
            'sufijo personalizado'       => ['Texto Largo', 5, '---', 'Texto---']
        ];
    }

    public function testTruncateThrowsExceptionOnZeroOrNegative(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->helper->truncate('Test', 0);
    }

    #[DataProvider('slugProvider')]
    public function testToSlugBehaviors(string $input, string $expected): void
    {
        $this->assertEquals($expected, $this->helper->toSlug($input));
    }

    public static function slugProvider(): array
    {
        return [
            'caso exitoso: basico'             => ['Hola Mundo 2026', 'hola-mundo-2026'],
            'caso borde: caracteres especiales' => ['¡Hola Mundo! 2024', 'hola-mundo-2024'],
            'caso borde: multiples espacios'   => ['Texto   con    muchos   espacios', 'texto-con-muchos-espacios'],
            'caso borde: vacio'                => ['', '']
        ];
    }

    #[DataProvider('wordCountProvider')]
    public function testCountWordsBehaviors(string $input, int $expected): void
    {
        $this->assertEquals($expected, $this->helper->countWords($input));
    }

    public static function wordCountProvider(): array
    {
        return [
            'caso exitoso: frase normal'       => ['Escribiendo pruebas unitarias', 3],
            'caso borde: multiples espacios'   => ['PHP    es    un  lenguaje', 4],
            'caso borde: solo espacios'        => ['     ', 0],
            'caso borde: vacio'                => ['', 0]
        ];
    }
}