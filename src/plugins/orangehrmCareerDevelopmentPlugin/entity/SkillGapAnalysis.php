<?php

namespace OrangeHRM\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ohrm_skill_gap_analysis")
 * @ORM\Entity
 */
class SkillGapAnalysis
{
    /**
     * @var int
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private int $id;

    /**
     * @var Employee
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\Employee")
     * @ORM\JoinColumn(name="emp_number", referencedColumnName="emp_number", onDelete="CASCADE")
     */
    private Employee $employee;

    /**
     * @var string
     * @ORM\Column(name="required_skill", type="string", length=255)
     */
    private string $requiredSkill;

    /**
     * @var int
     * @ORM\Column(name="current_level", type="integer")
     */
    private int $currentLevel;

    /**
     * @var int
     * @ORM\Column(name="target_level", type="integer")
     */
    private int $targetLevel;

    public function getId(): int
    {
        return $this->id;
    }

    public function getEmployee(): Employee
    {
        return $this->employee;
    }

    public function setEmployee(Employee $employee): void
    {
        $this->employee = $employee;
    }

    public function getRequiredSkill(): string
    {
        return $this->requiredSkill;
    }

    public function setRequiredSkill(string $requiredSkill): void
    {
        $this->requiredSkill = $requiredSkill;
    }

    public function getCurrentLevel(): int
    {
        return $this->currentLevel;
    }

    public function setCurrentLevel(int $currentLevel): void
    {
        $this->currentLevel = $currentLevel;
    }

    public function getTargetLevel(): int
    {
        return $this->targetLevel;
    }

    public function setTargetLevel(int $targetLevel): void
    {
        $this->targetLevel = $targetLevel;
    }
}
