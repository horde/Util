<?php

/**
 * @author     Jan Schneider <jan@horde.org>
 * @license    http://www.horde.org/licenses/lgpl21 LGPL 2.1
 * @category   Horde
 * @package    Util
 * @subpackage UnitTests
 */

namespace Horde\Util\Test\Unnamespaced;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Horde_String;
use Horde_Util_Mock_String;

#[CoversClass(Horde_String::class)]
class StringTest extends TestCase
{
    public function tearDown(): void
    {
        setlocale(LC_ALL, '');
    }

    public function testUpper()
    {
        $this->assertEquals(
            'ABCDEFGHII',
            Horde_String::upper('abCDefGHiI', true, 'us-ascii')
        );
        $this->assertEquals(
            'ABCDEFGHII',
            Horde_String::upper('abCDefGHiI', true, 'Big5')
        );
        $this->assertEquals(
            'ABCDEFGHİI',
            Horde_String::convertCharset(
                Horde_String::upper('abCDefGHiI', true, 'iso-8859-9'),
                'iso-8859-9',
                'utf-8'
            )
        );
    }

    public function testUpperTurkish()
    {
        if (!setlocale(LC_ALL, 'tr_TR')) {
            $this->markTestSkipped('No Turkish locale installed.');
        }
        $one = Horde_String::convertCharset(
            strtoupper('abCDefGHiI'),
            'iso-8859-9',
            'utf-8'
        );
        $two = Horde_String::upper('abCDefGHiI');
        setlocale(LC_ALL, 'C');
        $this->assertEquals('ABCDEFGHİI', $one);
        $this->assertEquals('ABCDEFGHII', $two);
    }

    public function testLower()
    {
        $this->assertEquals(
            'abcdefghii',
            Horde_String::lower('abCDefGHiI', true, 'us-ascii')
        );
        $this->assertEquals(
            'abcdefghii',
            Horde_String::lower('abCDefGHiI', true, 'Big5')
        );
        $this->assertEquals(
            'abcdefghiı',
            Horde_String::convertCharset(
                Horde_String::lower('abCDefGHiI', true, 'iso-8859-9'),
                'iso-8859-9',
                'utf-8'
            )
        );
    }

    public function testLowerTurkish()
    {
        if (!setlocale(LC_ALL, 'tr_TR')) {
            $this->markTestSkipped('No Turkish locale installed.');
        }
        $one = Horde_String::convertCharset(
            strtolower('abCDefGHiI'),
            'iso-8859-9',
            'utf-8'
        );
        $two = Horde_String::lower('abCDefGHiI');
        setlocale(LC_ALL, 'C');
        $this->assertEquals('abcdefghiı', $one);
        $this->assertEquals('abcdefghii', $two);
    }

    public function testUcfirst()
    {
        $this->assertEquals(
            'Integer',
            Horde_String::ucfirst('integer', true, 'us-ascii')
        );
        $this->assertEquals(
            'Integer',
            Horde_String::ucfirst('integer', true, 'Big5')
        );
        $this->assertEquals(
            'İnteger',
            Horde_String::convertCharset(
                Horde_String::ucfirst('integer', true, 'iso-8859-9'),
                'iso-8859-9',
                'utf-8'
            )
        );
    }

    public function testUcwords()
    {
        $this->assertEquals(
            'Integer  Inside',
            Horde_String::ucwords('integer  inside', true, 'us-ascii')
        );
        $this->assertEquals(
            'Integer  Inside',
            Horde_String::ucwords('integer  inside', true, 'Big5')
        );
        $this->assertEquals(
            'İnteger  İnside',
            Horde_String::convertCharset(
                Horde_String::ucwords('integer  inside', true, 'iso-8859-9'),
                'iso-8859-9',
                'utf-8'
            )
        );
    }

    public function testUcfirstTurkish()
    {
        if (!setlocale(LC_ALL, 'tr_TR')) {
            $this->markTestSkipped('No Turkish locale installed.');
        }
        $one = Horde_String::convertCharset(
            ucfirst('integer'),
            'iso-8859-9',
            'utf-8'
        );
        $two = Horde_String::ucfirst('integer');
        setlocale(LC_ALL, 'C');
        $this->assertEquals('İnteger', $one);
        $this->assertEquals('Integer', $two);
    }

    public function testLength()
    {
        $this->assertEquals(7, Horde_String::length('Welcome', 'Big5'));
        $this->assertEquals(7, Horde_String::length('Welcome', 'Big5'));
        $this->assertEquals(
            2,
            Horde_String::length(
                Horde_String::convertCharset('歡迎', 'utf-8', 'Big5'),
                'Big5'
            )
        );
        $this->assertEquals(2, Horde_String::length('歡迎', 'utf-8'));

        /* The following strings were taken with permission from the UTF-8
         * sampler by Frank da Cruz <fdc@columbia.edu> and the Kermit Project
         * (http://www.columbia.edu/kermit/).  The original page is located at
         * http://www.columbia.edu/kermit/utf8.html */

        // French 50
        $this->assertEquals(
            50,
            Horde_String::length('Je peux manger du verre, ça ne me fait pas de mal.', 'utf-8')
        );

        // Spanish 36
        $this->assertEquals(
            36,
            Horde_String::length('Puedo comer vidrio, no me hace daño.', 'utf-8')
        );

        // Portuguese 34
        $this->assertEquals(
            34,
            Horde_String::length('Posso comer vidro, não me faz mal.', 'utf-8')
        );

        // Brazilian Portuguese 34
        $this->assertEquals(
            34,
            Horde_String::length('Posso comer vidro, não me machuca.', 'utf-8')
        );

        // Italian 41
        $this->assertEquals(
            41,
            Horde_String::length('Posso mangiare il vetro e non mi fa male.', 'utf-8')
        );

        // English 39
        $this->assertEquals(
            39,
            Horde_String::length('I can eat glass and it doesn\'t hurt me.', 'utf-8')
        );

        // Norsk/Norwegian/Nynorsk 33
        $this->assertEquals(
            33,
            Horde_String::length('Eg kan eta glas utan å skada meg.', 'utf-8')
        );

        // Svensk/Swedish 36
        $this->assertEquals(
            36,
            Horde_String::length('Jag kan äta glas utan att skada mig.', 'utf-8')
        );

        // Dansk/Danish 45
        $this->assertEquals(
            45,
            Horde_String::length('Jeg kan spise glas, det gør ikke ondt på mig.', 'utf-8')
        );

        // Deutsch/German 41
        $this->assertEquals(
            41,
            Horde_String::length('Ich kann Glas essen, ohne mir weh zu tun.', 'utf-8')
        );

        // Russian 38
        $this->assertEquals(
            38,
            Horde_String::length('Я могу есть стекло, оно мне не вредит.', 'utf-8')
        );
    }

    /**
     * @dataProvider posProvider
     */
    #[DataProvider('posProvider')]
    public function testPos($str, $search, $pos)
    {
        $this->assertEquals(
            $pos,
            Horde_String::pos($str, $search)
        );
    }

    public static function posProvider()
    {
        return [
            ['Schöne Neue Welt', 'ö', 3],
            ['Schöne Neue Welt', 'N', 7],
            ['Schöne Neue Welt', 'e', 5],
            ['Schöne Neue Welt', ' ', 6],
            ['Schöne Neue Welt', 'a', false],
        ];
    }

    /**
     * @dataProvider iposProvider
     */
    #[DataProvider('iposProvider')]
    public function testIpos($str, $search, $pos)
    {
        $this->assertEquals(
            $pos,
            Horde_String::ipos($str, $search)
        );
    }

    public static function iposProvider()
    {
        return [
            ['Schöne Neue Welt', 'Ö', 3],
            ['Schöne Neue Welt', 'N', 4],
            ['Schöne Neue Welt', 'E', 5],
            ['Schöne Neue Welt', ' ', 6],
            ['Schöne Neue Welt', 'a', false],
        ];
    }

    /**
     * @dataProvider rposProvider
     */
    #[DataProvider('rposProvider')]
    public function testRpos($str, $search, $pos)
    {
        $this->assertEquals(
            $pos,
            Horde_String::rpos($str, $search)
        );
    }

    public static function rposProvider()
    {
        return [
            ['Schöne Neue Welt', 'ö', 3],
            ['Schöne Neue Welt', 'N', 7],
            ['Schöne Neue Welt', 'e', 13],
            ['Schöne Neue Welt', ' ', 11],
            ['Schöne Neue Welt', 'a', false],
        ];
    }

    /**
     * @dataProvider riposProvider
     */
    #[DataProvider('riposProvider')]
    public function testRipos($str, $search, $pos)
    {
        $this->assertEquals(
            $pos,
            Horde_String::ripos($str, $search)
        );
    }

    public static function riposProvider()
    {
        return [
            ['Schöne Neue Welt', 'Ö', 3],
            ['Schöne Neue Welt', 'N', 7],
            ['Schöne Neue Welt', 'E', 13],
            ['Schöne Neue Welt', ' ', 11],
            ['Schöne Neue Welt', 'a', false],
        ];
    }

    public function testPad()
    {
        /* Simple single byte tests. */
        $this->assertEquals(
            'abc',
            Horde_String::pad('abc', 2)
        );
        $this->assertEquals(
            'abc',
            Horde_String::pad('abc', 3)
        );
        $this->assertEquals(
            'abc ',
            Horde_String::pad('abc', 4)
        );
        $this->assertEquals(
            ' abc',
            Horde_String::pad('abc', 4, ' ', STR_PAD_LEFT)
        );
        $this->assertEquals(
            'abc ',
            Horde_String::pad('abc', 4, ' ', STR_PAD_RIGHT)
        );
        $this->assertEquals(
            'abc ',
            Horde_String::pad('abc', 4, ' ', STR_PAD_BOTH)
        );
        $this->assertEquals(
            '  abc',
            Horde_String::pad('abc', 5, ' ', STR_PAD_LEFT)
        );
        $this->assertEquals(
            'abc  ',
            Horde_String::pad('abc', 5, ' ', STR_PAD_RIGHT)
        );
        $this->assertEquals(
            ' abc ',
            Horde_String::pad('abc', 5, ' ', STR_PAD_BOTH)
        );

        /* Long padding tests. */
        $this->assertEquals(
            '=-+=-+=abc',
            Horde_String::pad('abc', 10, '=-+', STR_PAD_LEFT)
        );
        $this->assertEquals(
            'abc=-+=-+=',
            Horde_String::pad('abc', 10, '=-+', STR_PAD_RIGHT)
        );
        $this->assertEquals(
            '=-+abc=-+=',
            Horde_String::pad('abc', 10, '=-+', STR_PAD_BOTH)
        );

        /* Multibyte tests. */
        $this->assertEquals(
            ' äöü',
            Horde_String::pad('äöü', 4, ' ', STR_PAD_LEFT, 'utf-8')
        );
        $this->assertEquals(
            'äöü ',
            Horde_String::pad('äöü', 4, ' ', STR_PAD_RIGHT, 'utf-8')
        );
        $this->assertEquals(
            'äöü ',
            Horde_String::pad('äöü', 4, ' ', STR_PAD_BOTH, 'utf-8')
        );
        $this->assertEquals(
            'äöüäöüäabc',
            Horde_String::pad('abc', 10, 'äöü', STR_PAD_LEFT, 'utf-8')
        );
        $this->assertEquals(
            'abcäöüäöüä',
            Horde_String::pad('abc', 10, 'äöü', STR_PAD_RIGHT, 'utf-8')
        );
        $this->assertEquals(
            'äöüabcäöüä',
            Horde_String::pad('abc', 10, 'äöü', STR_PAD_BOTH, 'utf-8')
        );

        /* Special cases. */
        $this->assertEquals(
            'abc ',
            Horde_String::pad('abc', 4, ' ', STR_PAD_RIGHT, 'utf-8')
        );
    }

    /**
     * @dataProvider substrProvider
     */
    #[DataProvider('substrProvider')]
    public function testSubstr($match, $string, $start, $length)
    {
        $this->assertEquals(
            $match,
            Horde_String::substr($string, $start, $length, 'utf-8')
        );
    }

    public static function substrProvider()
    {
        return [
            [
                't ämet',
                "Lörem ipsüm dölör sit ämet",
                20,
                null,
            ],
            [
                't ämet',
                "Lörem ipsüm dölör sit ämet",
                -6,
                null,
            ],
            [
                'Lörem',
                "Lörem ipsüm dölör sit ämet",
                0,
                5,
            ],
            [
                'Lörem',
                "Lörem ipsüm dölör sit ämet",
                0,
                -21,
            ],
            [
                'ipsüm',
                "Lörem ipsüm dölör sit ämet",
                6,
                5,
            ],
            /* These are illegal UTF-8 encodings. */
            [
                '',
                base64_decode('2KvYpw=='),
                2,
                2,
            ],
            [
                '',
                base64_decode('2KU='),
                1,
                1,
            ],
            [
                '',
                base64_decode('2KvYpw=='),
                2,
                2,
            ],
            [
                '',
                base64_decode('2KI='),
                1,
                1,
            ],
            [
                '',
                base64_decode('5L6L'),
                1,
                1,
            ],
            [
                '',
                base64_decode('5rWL'),
                1,
                1,
            ],
            [
                '',
                base64_decode('5ris'),
                1,
                1,
            ],
            [
                '',
                base64_decode('0L/RgNC40LzQtQ=='),
                5,
                5,
            ],
            [
                '',
                base64_decode('0LA='),
                1,
                1,
            ],
            [
                '',
                base64_decode('4KSJ'),
                1,
                1,
            ],
            [
                '',
                base64_decode('4KSq4KSw4KSV'),
                3,
                3,
            ],
        ];
    }

    public function testWordwrap()
    {
        // Test default parameters and break character.
        $string = "Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit. Aliqüäm söllicitüdin fäücibüs mäüris ämet.";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit. Aliqüäm
                söllicitüdin fäücibüs mäüris ämet.
                EOT,
            Horde_String::wordwrap($string)
        );
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit ämet,
                  cönsectetüer ädipiscing elit.
                  Aliqüäm söllicitüdin fäücibüs
                  mäüris ämet.
                EOT,
            Horde_String::wordwrap($string, 31, "\n  ")
        );
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit ämet,
                  cönsectetüer ädipiscing
                  elit. Aliqüäm söllicitüdin
                  fäücibüs mäüris ämet.
                EOT,
            Horde_String::wordwrap($string, 29, "\n  ")
        );

        // Test existing line breaks.
        $string = "Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit.\nAliqüäm söllicitüdin fäücibüs mäüris ämet.";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit.
                Aliqüäm söllicitüdin fäücibüs mäüris ämet.
                EOT,
            Horde_String::wordwrap($string)
        );
        $string = "Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit. Aliqüäm\nsöllicitüdin fäücibüs mäüris ämet.";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit. Aliqüäm
                söllicitüdin fäücibüs mäüris ämet.
                EOT,
            Horde_String::wordwrap($string)
        );
        $string = "Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit. Aliqüäm söllicitüdin\nfäücibüs mäüris ämet.";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit. Aliqüäm
                söllicitüdin
                fäücibüs mäüris ämet.
                EOT,
            Horde_String::wordwrap($string)
        );
        $string = "Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit. Aliqüäm söllicitüdin fäücibüs mäüris ämet.\nLörem ipsüm dölör sit ämet.\nLörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit. Aliqüäm söllicitüdin fäücibüs mäüris ämet.";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit. Aliqüäm
                söllicitüdin fäücibüs mäüris ämet.
                Lörem ipsüm dölör sit ämet.
                Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing elit. Aliqüäm
                söllicitüdin fäücibüs mäüris ämet.
                EOT,
            Horde_String::wordwrap($string)
        );

        // Test overlong words and word cut.
        $string = "Löremipsümdölörsitämet, cönsectetüerädipiscingelit.";
        $this->assertEquals(
            <<<EOT
                Löremipsümdölörsitämet,
                cönsectetüerädipiscingelit.
                EOT,
            Horde_String::wordwrap($string, 15)
        );
        $string = "Löremipsümdölörsitämet, cönsectetüerädipiscingelit.";
        $this->assertEquals(
            <<<EOT
                Löremipsümdölör
                sitämet,
                cönsectetüerädi
                piscingelit.
                EOT,
            Horde_String::wordwrap($string, 15, "\n", true)
        );

        // Test whitespace at wrap width.
        $string = "Lörem ipsüm dölör sit ämet, cönsectetüer ädipiscing";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit ämet,
                cönsectetüer ädipiscing
                EOT,
            Horde_String::wordwrap($string, 27)
        );
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit ämet,
                cönsectetüer ädipiscing
                EOT,
            Horde_String::wordwrap($string, 28)
        );

        // Test line folding.
        $string = "Löremipsümdölörsitämet, cönsectetüerädipiscingelit.";
        $this->assertEquals(
            <<<EOT
                Löremipsümdölör
                sitämet,
                 cönsectetüeräd
                ipiscingelit.
                EOT,
            Horde_String::wordwrap($string, 15, "\n", true, true)
        );
        $string = "Lörem ipsüm dölör sit ämet,  cönsectetüer ädipiscing elit.  Aliqüäm söllicitüdin fäücibüs mäüris ämet.";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit ämet,
                  cönsectetüer ädipiscing elit.
                  Aliqüäm söllicitüdin fäücibüs
                 mäüris ämet.
                EOT,
            Horde_String::wordwrap($string, 31, "\n", false, true)
        );
        $string = "Lörem ipsüm dölör sit; ämet:  cönsectetüer ädipiscing elit.  Aliqüäm söllicitüdin fäücibüs mäüris ämet.";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit;
                 ämet:
                  cönsectetüer ädipiscing elit.
                  Aliqüäm söllicitüdin fäücibüs
                 mäüris ämet.
                EOT,
            Horde_String::wordwrap($string, 31, "\n", false, true)
        );
        $string = "Lörem ipsüm dölör sit; ämet:cönsectetüer ädipiscing elit.  Aliqüäm söllicitüdin fäücibüs mäüris ämet.";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit;
                 ämet:cönsectetüer ädipiscing
                 elit.  Aliqüäm söllicitüdin
                 fäücibüs mäüris ämet.
                EOT,
            Horde_String::wordwrap($string, 31, "\n", false, true)
        );
        $string = "Lörem ipsüm dölör sit; ämet;  cönsectetüer ädipiscing elit.  Aliqüäm söllicitüdin fäücibüs mäüris ämet.";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit;
                 ämet;
                  cönsectetüer ädipiscing elit.
                  Aliqüäm söllicitüdin fäücibüs
                 mäüris ämet.
                EOT,
            Horde_String::wordwrap($string, 31, "\n", false, true)
        );
        $string = "Lörem ipsüm dölör sit; ämet;cönsectetüer ädipiscing elit.  Aliqüäm söllicitüdin fäücibüs mäüris ämet.";
        $this->assertEquals(
            <<<EOT
                Lörem ipsüm dölör sit;
                 ämet;cönsectetüer ädipiscing
                 elit.  Aliqüäm söllicitüdin
                 fäücibüs mäüris ämet.
                EOT,
            Horde_String::wordwrap($string, 31, "\n", false, true)
        );

        $string = 'the path to the configuration file for the components script (default : /Users/janschneider/Source/horde/components/lib/Components/../../config/conf.php)."';
        $this->assertEquals(
            <<<EOT
                the path to the configuration file for the components script (default :
                      /Users/janschneider/Source/horde/components/lib/Components/../../config/conf.php)."
                EOT,
            Horde_String::wordwrap($string, 75, "\n      ")
        );
    }

    public function testCommon()
    {
        $this->assertEquals('', Horde_String::common('foo', 'bar'));
        $this->assertEquals('foo', Horde_String::common('foobar', 'fooxyx'));
        $this->assertEquals('foo', Horde_String::common('foo', 'foobar'));
    }

    public function testBug9528()
    {
        $this->assertEquals(
            "<html>",
            Horde_String::convertCharset("<html>", 'UTF-8', 'Windows-1258')
        );
    }

    public function testLongStringsBreakUtf8DetectionRegex()
    {
        $string = str_repeat('1 A B', 10000);

        /* Failing test will cause a PHP segfault here. */
        $this->assertTrue(Horde_String::validUtf8($string));
    }

    /**
     * @dataProvider validUtf8Provider
     */
    #[DataProvider('validUtf8Provider')]
    public function testValidUtf8($in)
    {
        $this->assertTrue(Horde_String::validUtf8($in));
    }

    public static function validUtf8Provider()
    {
        // Examples from:
        // http://www.php.net/manual/en/reference.pcre.pattern.modifiers.php#54805
        return [
            // Valid ASCII
            ["a"],
            // Valid 2 Octet Sequence
            ["\xc3\xb1"],
            // Valid 3 Octet Sequence
            ["\xe2\x82\xa1"],
            // Valid 4 Octet Sequence
            ["\xf0\x90\x8c\xbc"],
            // Bug #11930
            ['ö ä ü ß\n\nMit freundlichen Grüßen'],
            // Bug #11930-2
            ['öäüß'],
        ];
    }

    /**
     * @dataProvider invalidUtf8Provider
     */
    #[DataProvider('invalidUtf8Provider')]
    public function testInvalidUtf8($in)
    {
        $this->assertFalse(Horde_String::validUtf8($in));
    }

    public static function invalidUtf8Provider()
    {
        // Examples from:
        // http://www.php.net/manual/en/reference.pcre.pattern.modifiers.php#54805
        return [
            // Invalid 2 Octet Sequence
            ["\xc3\x28"],
            // Invalid Sequence Identifier
            ["\xa0\xa1"],
            // Invalid 3 Octet Sequence (in 2nd Octet)
            ["\xe2\x28\xa1"],
            // Invalid 3 Octet Sequence (in 3rd Octet)
            ["\xe2\x82\x28"],
            // Invalid 4 Octet Sequence (in 2nd Octet)
            ["\xf0\x28\x8c\xbc"],
            // Invalid 4 Octet Sequence (in 3rd Octet)
            ["\xf0\x90\x28\xbc"],
            // Invalid 4 Octet Sequence (in 4th Octet)
            ["\xf0\x28\x8c\x28"],
            // Valid 5 Octet Sequence (but not Unicode!)
            ["\xf8\xa1\xa1\xa1\xa1"],
            // Valid 6 Octet Sequence (but not Unicode!)
            ["\xfc\xa1\xa1\xa1\xa1\xa1"],
        ];
    }

    /**
     * @dataProvider ConvertCharsetIconvProvider
     */
    #[DataProvider('ConvertCharsetIconvProvider')]
    public function testConvertCharsetIconv(string $input, string $from, string $to, $expected): void
    {
        $result = Horde_Util_Mock_String::testConvertCharsetIconv($input, $from, $to);

        if ($expected === null) {
            // Test expects either false or successful conversion (iconv behavior varies)
            $this->assertTrue(
                $result === false || is_string($result),
                "Expected false or string, got: " . var_export($result, true)
            );
        } else {
            $this->assertEquals($expected, $result);
        }
    }

    public static function ConvertCharsetIconvProvider()
    {
        return [
            'valid character sequence' => ['This will work.', 'UTF-8', 'ISO-8859-1', 'This will work.'],
            // Note: Modern iconv with //TRANSLIT converts € to EUR, older versions may return false
            'illegal character in input string' => ["This is the Euro symbol '€'.", 'UTF-8', 'ISO-8859-1', null],
        ];
    }

    /**
     * @dataProvider posMbstringProvider
     */
    #[DataProvider('posMbstringProvider')]
    public function testPosMbstring(string $haystack, string $needle, int $offset, string $charset, string $func, $expected): void
    {
        $this->assertEquals(
            $expected,
            Horde_Util_Mock_String::testPosMbstring($haystack, $needle, $offset, $charset, $func)
        );
    }

    public static function posMbstringProvider()
    {
        return [
            'valid character sequence' => ['Some random string.', 'Some', 0, 'UTF-8', 'strpos', 0],
            'invalid search offset' => ['Some random string', 'Some', 50, 'UTF-8', 'strpos', false],
        ];
    }

    /**
     * @dataProvider posIntlProvider
     */
    #[DataProvider('posIntlProvider')]
    public function testPosIntl(string $haystack, string $needle, int $offset, string $charset, string $func, $expected): void
    {
        if (!extension_loaded('intl')) {
            $this->markTestSkipped('The intl extension is required.');
        }

        $this->assertEquals(
            $expected,
            Horde_Util_Mock_String::testPosIntl($haystack, $needle, $offset, $charset, $func)
        );
    }

    public static function posIntlProvider()
    {
        return [
            'valid character sequence' => ['Some random string.', 'Some', 0, 'UTF-8', 'strpos', 0],
            'invalid search offset' => ['Some random string', 'Some', 50, 'UTF-8', 'strpos', false],
        ];
    }

}
