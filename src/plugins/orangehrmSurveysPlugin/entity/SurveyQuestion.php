<?php

namespace OrangeHRM\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ohrm_survey_question")
 * @ORM\Entity
 */
class SurveyQuestion
{
    /**
     * @var int
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private int $id;

    /**
     * @var Survey
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\Survey")
     * @ORM\JoinColumn(name="survey_id", referencedColumnName="id", onDelete="CASCADE")
     */
    private Survey $survey;

    /**
     * @var string
     * @ORM\Column(name="question_text", type="text")
     */
    private string $questionText;

    /**
     * @var string
     * @ORM\Column(name="question_type", type="string", length=50, options={"default": "Text"})
     */
    private string $questionType = 'Text';

    public function getId(): int
    {
        return $this->id;
    }

    public function getSurvey(): Survey
    {
        return $this->survey;
    }

    public function setSurvey(Survey $survey): void
    {
        $this->survey = $survey;
    }

    public function getQuestionText(): string
    {
        return $this->questionText;
    }

    public function setQuestionText(string $questionText): void
    {
        $this->questionText = $questionText;
    }

    public function getQuestionType(): string
    {
        return $this->questionType;
    }

    public function setQuestionType(string $questionType): void
    {
        $this->questionType = $questionType;
    }
}
