const StringHelper = require('../StringHelper');

describe('StringHelper Tests', () => {
    let helper;

    beforeEach(() => {
        helper = new StringHelper();
    });

    test('truncate texto corto', () => {
        expect(helper.truncate('Hola', 10)).toBe('Hola');
    });

    test('truncate limite exacto', () => {
        expect(helper.truncate('Desarrollo', 10)).toBe('Desarrollo');
    });

    test('truncate texto largo', () => {
        expect(helper.truncate('Programando en JS', 11)).toBe('Programando...');
    });

    test('truncate lanza excepcion', () => {
        expect(() => helper.truncate('Test', 0)).toThrow();
    });

    test('toSlug basico', () => {
        expect(helper.toSlug('Hola Mundo 2026')).toBe('hola-mundo-2026');
    });

    test('toSlug caracteres especiales', () => {
        expect(helper.toSlug('¡Hola Mundo! 2024')).toBe('hola-mundo-2024');
    });

    test('toSlug vacio', () => {
        expect(helper.toSlug('')).toBe('');
    });

    test('countWords frase normal', () => {
        expect(helper.countWords('Escribiendo pruebas unitarias')).toBe(3);
    });

    test('countWords multiples espacios', () => {
        expect(helper.countWords('JS    es    un  lenguaje')).toBe(4);
    });

    test('countWords vacio', () => {
        expect(helper.countWords('     ')).toBe(0);
    });
});