<?php
declare(strict_types=1);

namespace Tests;

use Ruflector\PluralizationMode;
use Ruflector\Ruflector;
use PHPUnit\Framework\TestCase;

/**
 * Tests for compound expression pluralization feature
 */
class CompoundExpressionTest extends TestCase
{
    private array $compoundExpressionAssets = [
        'протокол доступа' => 'протоколы доступа',
        'источник обращения' => 'источники обращения',
        'степень влияния' => 'степени влияния',
        'запрос на изменение' => 'запросы на изменение',
        'статус обращения' => 'статусы обращения',
        'Контактное лицо' => 'Контактные лица',
        'контактные данные' => 'контактные данные', // invariable plural
        'красивый дом' => 'красивые дома',
        'новый проект' => 'новые проекты',
        'сложный тест' => 'сложные тесты',
        'протокол доступа к данным' => 'протоколы доступа к данным',
        'группа хостов в сервисе' => 'группы хостов в сервисе',
        'статус статьи' => 'статусы статьи',
        'статус статей' => 'статусы статей',
        'коэффициент для расчета' => 'коэффициенты для расчета',
        'слой геоинформационной системы' => 'слои геоинформационной системы',
        'стиль объектов' => 'стили объектов',
        'слой пирога' => 'слои пирога',
        'рабочее пространство' => 'рабочие пространства',
        'типовой инцидент' => 'типовые инциденты', // main part is "инцидент", not "типовой", adjective should agree
        'Последующее действие' => 'Последующие действия', // adjective should agree
    ];
    
    private array $allWordsPluralizationAssets = [
        // All words mode should pluralize everything possible
        'протокол доступа' => 'протоколы доступов',
        'источник обращения' => 'источники обращений',
        'Контактное лицо' => 'Контактные лица',
        'контактные данные' => 'контактные данные', // invariable plural
        'красивый дом' => 'красивые дома',
        'новый проект' => 'новые проекты',
        'степень влияния' => 'степени влияний',
        'запрос на изменение' => 'запросы на изменения',
        'статус обращения' => 'статусы обращений',
        'статус статьи' => 'статусы статей',
        'коэффициент для расчета' => 'коэффициенты для расчетов',
        'слой геоинформационной системы' => 'слои геоинформационных систем',
        'стиль объектов' => 'стили объектов',
        'слой пирога' => 'слои пирогов',
        'рабочее пространство' => 'рабочие пространства',
        'типовой инцидент' => 'типовые инциденты',
        'Последующее действие' => 'Последующие действия',
    ];
    
    /**
     * Test default compound expression pluralization (main word only)
     */
    public function testCompoundExpressionMainWordOnly(): void
    {
        $ruflector = new Ruflector();
        
        foreach ($this->compoundExpressionAssets as $input => $expected) {
            $actual = $ruflector->pluralize($input, mode: PluralizationMode::MAIN_WORD_ONLY);
            static::assertEquals($expected, $actual, sprintf(
                'Failed pluralizing compound expression "%s". Expected "%s", got "%s"',
                $input,
                $expected,
                $actual
            ));
        }
    }
    
    /**
     * Test compound expression pluralization with all words mode
     */
    public function testCompoundExpressionAllWords(): void
    {
        $ruflector = new Ruflector();
        
        foreach ($this->allWordsPluralizationAssets as $input => $expected) {
            $actual = $ruflector->pluralize($input, mode: PluralizationMode::ALL_WORDS);
            static::assertEquals($expected, $actual, sprintf(
                'Failed pluralizing compound expression "%s" with ALL_WORDS mode. Expected "%s", got "%s"',
                $input,
                $expected,
                $actual
            ));
        }
    }
    
    /**
     * Test that default mode is MAIN_WORD_ONLY
     */
    public function testDefaultModeIsMainWordOnly(): void
    {
        $ruflector = new Ruflector();
        
        $input = 'протокол доступа';
        $defaultResult = $ruflector->pluralize($input);
        $mainWordOnlyResult = $ruflector->pluralize($input, mode: PluralizationMode::MAIN_WORD_ONLY);
        
        static::assertEquals($mainWordOnlyResult, $defaultResult, 
            'Default pluralization mode should be MAIN_WORD_ONLY');
    }
    
    /**
     * Test preposition handling in compound expressions
     */
    public function testPrepositionHandling(): void
    {
        $ruflector = new Ruflector();
        
        $testCases = [
            'запрос на изменение' => 'запросы на изменение',
            'книга на столе' => 'книги на столе', 
            'дом у дороги' => 'дома у дороги',
            'яблоко на снегу' => 'яблоки на снегу',
            'стол у окна' => 'столы у окна',
            'элемент управления' => 'элементы управления',
            'система управления' => 'системы управления',
        ];
        
        foreach ($testCases as $input => $expected) {
            $actual = $ruflector->pluralize($input, mode: PluralizationMode::MAIN_WORD_ONLY);
            static::assertEquals($expected, $actual, sprintf(
                'Failed handling preposition in "%s". Expected "%s", got "%s"',
                $input,
                $expected,
                $actual
            ));
        }
    }
}
