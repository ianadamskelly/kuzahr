<?php

namespace OrangeHRM\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ohrm_survey_response")
 * @ORM\Entity
 */
class SurveyResponse
{
    /**
     * @var int
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private int $id;

    /**
     * @var SurveyQuestion
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\SurveyQuestion")
     * @ORM\JoinColumn(name="question_id", referencedColumnName="id", onDelete="CASCADE")
     */
    private SurveyQuestion $question;

    /**
     * @var Employee|null
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\Employee")
     * @ORM\JoinColumn(name="emp_number", referencedColumnName="emp_number", onDelete="SET NULL")
     */
    private ?Employee $employee;

    /**
     * @var string|null
     * @ORM\Column(name="response_text", type="text", nullable=true)
     */
    private ?string $responseText;

    /**
     * @var \DateTime
     * @ORM\Column(name="submitted_at", type="datetime")
     */
    private \DateTime $submittedAt;

    public function __construct()
    {
        $this->submittedAt = new \DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getQuestion(): SurveyQuestion
    {
        return $this->question;
    }

    public function setQuestion(SurveyQuestion $question): void
    {
        $this->question = $question;
    }

    public function getEmployee(): ?Employee
    {
        return $this->employee;
    }

    public function setEmployee(?Employee $employee): void
    {
        $this->employee = $employee;
    }

    public function getResponseText(): ?string
    {
        return $this->responseText;
    }

    public function setResponseText(?string $responseText): void
    {
        $this->responseText = $responseText;
    }

    public function getSubmittedAt(): \DateTime
    {
        return $this->submittedAt;
    }
}
