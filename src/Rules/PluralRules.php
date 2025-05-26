<?php
declare(strict_types=1);

namespace Ruflector\Rules;

use Ruflector\Gender\Gender;
use Ruflector\GrammaticalCase\GrammaticalCase;
use Ruflector\SpeechPart\SpeechPart;

/**
 * Правила склонения во множественное число
 */
class PluralRules
{
    private readonly Gender $gender;
    private readonly GrammaticalCase $grammaticalCase;
    private readonly SpeechPart $speechPart;
    
    /**
     * @param Gender $gender
     * @return $this
     */
    public function setGender(Gender $gender): self
    {
        $this->gender = $gender;
        return $this;
    }
    
    /**
     * @param GrammaticalCase $grammaticalCase
     * @return $this
     */
    public function setGrammaticalCase(GrammaticalCase $grammaticalCase): self
    {
        $this->grammaticalCase = $grammaticalCase;
        return $this;
    }
    
    /**
     * @param SpeechPart $speechPart
     * @return $this
     */
    public function setSpeechPart(SpeechPart $speechPart): self
    {
        $this->speechPart = $speechPart;
        return $this;
    }
    
    /**
     * @return array<string, string>
     */
    public function getRules(): array
    {
        
        $rules = match($this->speechPart) {
            SpeechPart::NOUN => [
                Gender::MASCULINE->value => NounPluralRules::MASCULINE,
                Gender::FEMININE->value  => NounPluralRules::FEMININE,
                Gender::NEUTER->value    => NounPluralRules::NEUTER,
            ],
            SpeechPart::ADJECTIVE => [
                Gender::MASCULINE->value => AdjectivePluralRules::MASCULINE,
                Gender::FEMININE->value  => AdjectivePluralRules::FEMININE,
                Gender::NEUTER->value    => AdjectivePluralRules::NEUTER,
            ]
        };
        
        return $rules[$this->gender->value][$this->grammaticalCase->value] ?? [];
    }
}