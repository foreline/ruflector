<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

/**
 * Parts of speech list in russian language
 */
enum SpeechPart: string
{
    case NOUN = 'noun'; // существительное
    case ADJECTIVE = 'adjective'; // прилагательное
    case NUMERAL = 'numeral'; // числительное
    case PRONOUN = 'pronoun'; // местоимение
    case VERB = 'verb'; // глагол
    case PARTICIPLE = 'participle'; // причастие
    case ADVERBIAL_PARTICIPLE = 'adverbial_participle'; // деепричастие
    case ADVERB = 'adverb'; // наречие
}