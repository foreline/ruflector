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
    /** @return void */
    public function testDependentGenitiveAgreement(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'план нового проекта' => ['планы нового проекта', 'планы новых проектов'],
            'текст нового сообщения' => ['тексты нового сообщения', 'тексты новых сообщений'],
            'план последнего проекта' => ['планы последнего проекта', 'планы последних проектов'],
            'тип устройства' => ['типы устройства', 'типы устройств'],
            'вид окна' => ['виды окна', 'виды окон'],
            'тип полотенца' => ['типы полотенца', 'типы полотенец'],
            'вид солнца' => ['виды солнца', 'виды солнц'],
            'форма сердца' => ['формы сердца', 'формы сердец'],
            'тип новой заявки' => ['типы новой заявки', 'типы новых заявок'],
            'тип последней задачи' => ['типы последней задачи', 'типы последних задач'],
            'вид последней версии' => ['виды последней версии', 'виды последних версий'],
            'название хорошей книги' => ['названия хорошей книги', 'названия хороших книг'],
            'вид синего окна' => ['виды синего окна', 'виды синих окон'],
            'тип нового рабочего места' => ['типы нового рабочего места', 'типы новых рабочих мест'],
            'имя ребёнка' => ['имена ребёнка', 'имена детей'],
            'корень дерева' => ['корни дерева', 'корни деревьев'],
            "ВИД  БОЛЬШОГО\tОКНА" => ["ВИДЫ  БОЛЬШОГО\tОКНА", "ВИДЫ  БОЛЬШИХ\tОКОН"],
            'группа пользователей системы' => ['группы пользователей системы', 'группы пользователей систем'],
            'группа врачей клиники' => ['группы врачей клиники', 'группы врачей клиник'],
            'число дней отпуска' => ['числа дней отпуска', 'числа дней отпусков'],
            'вид корней дерева' => ['виды корней дерева', 'виды корней деревьев'],
            'план новых проектов' => ['планы новых проектов', 'планы новых проектов'],
            'вид новых версий' => ['виды новых версий', 'виды новых версий'],
            'тип новых заявок' => ['типы новых заявок', 'типы новых заявок'],
            'вид новых окон' => ['виды новых окон', 'виды новых окон'],
            'набор задач' => ['наборы задач', 'наборы задач'],
            'запрос на документ' => ['запросы на документ', 'запросы на документы'],
            'вид нового кафе' => ['виды нового кафе', 'виды новых кафе'],
        ];

        foreach ( $cases as $input => [$main, $all] ) {
            // Act
            $actualMain = $ruflector->pluralize($input);
            $actualAll = $ruflector->pluralize($input, mode: PluralizationMode::ALL_WORDS);

            // Assert
            static::assertSame($main, $actualMain, sprintf(
                'MAIN_WORD_ONLY: "%s" expected "%s", got "%s"', $input, $main, $actualMain
            ));
            static::assertSame($all, $actualAll, sprintf(
                'ALL_WORDS: "%s" expected "%s", got "%s"', $input, $all, $actualAll
            ));
        }
    }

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
        'версия приложения' => 'версии приложения',
        'тема сообщения' => 'темы сообщения',
        'имя пользователя' => 'имена пользователя',
        'настройка приложения' => 'настройки приложения',
        'тип настройки' => 'типы настройки',
        'станция метро' => 'станции метро',
        'новое пальто' => 'новые пальто',
        'маленький кенгуру' => 'маленькие кенгуру',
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
        'версия приложения' => 'версии приложений',
        'тема сообщения' => 'темы сообщений',
        'имя пользователя' => 'имена пользователей',
        'настройка приложения' => 'настройки приложений',
        'тип настройки' => 'типы настроек',
        'шаблон карточки' => 'шаблоны карточек',
        'цена платья' => 'цены платьев',
        'статус приложений' => 'статусы приложений',
        'журнал событий' => 'журналы событий',
        'станция метро' => 'станции метро',
        'чашка кофе' => 'чашки кофе',
        'новое пальто' => 'новые пальто',
        'маленький кенгуру' => 'маленькие кенгуру',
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
