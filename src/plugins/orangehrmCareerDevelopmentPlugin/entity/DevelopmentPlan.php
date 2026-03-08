<?php

namespace OrangeHRM\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ohrm_development_plan")
 * @ORM\Entity
 */
class DevelopmentPlan
{
    /**
     * @var int
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private int $id;

    /**
     * @var CareerGoal
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\CareerGoal")
     * @ORM\JoinColumn(name="goal_id", referencedColumnName="id", onDelete="CASCADE")
     */
    private CareerGoal $careerGoal;

    /**
     * @var string
     * @ORM\Column(name="action_item", type="text")
     */
    private string $actionItem;

    /**
     * @var \DateTime|null
     * @ORM\Column(name="target_date", type="date", nullable=true)
     */
    private ?\DateTime $targetDate;

    public function getId(): int
    {
        return $this->id;
    }

    public function getCareerGoal(): CareerGoal
    {
        return $this->careerGoal;
    }

    public function setCareerGoal(CareerGoal $careerGoal): void
    {
        $this->careerGoal = $careerGoal;
    }

    public function getActionItem(): string
    {
        return $this->actionItem;
    }

    public function setActionItem(string $actionItem): void
    {
        $this->actionItem = $actionItem;
    }

    public function getTargetDate(): ?\DateTime
    {
        return $this->targetDate;
    }

    public function setTargetDate(?\DateTime $targetDate): void
    {
        $this->targetDate = $targetDate;
    }
}
