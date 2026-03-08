<?php

namespace OrangeHRM\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ohrm_employee_training_record")
 * @ORM\Entity
 */
class EmployeeTrainingRecord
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
     * @var TrainingSession
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\TrainingSession")
     * @ORM\JoinColumn(name="session_id", referencedColumnName="id", onDelete="CASCADE")
     */
    private TrainingSession $session;

    /**
     * @var string
     * @ORM\Column(name="status", type="string", length=50, options={"default": "Scheduled"})
     */
    private string $status = 'Scheduled';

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

    public function getSession(): TrainingSession
    {
        return $this->session;
    }

    public function setSession(TrainingSession $session): void
    {
        $this->session = $session;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}
