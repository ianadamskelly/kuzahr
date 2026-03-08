<?php

namespace OrangeHRM\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ohrm_training_attachment")
 * @ORM\Entity
 */
class TrainingAttachment
{
    /**
     * @var int
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private int $id;

    /**
     * @var EmployeeTrainingRecord
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\EmployeeTrainingRecord")
     * @ORM\JoinColumn(name="record_id", referencedColumnName="id", onDelete="CASCADE")
     */
    private EmployeeTrainingRecord $record;

    /**
     * @var string
     * @ORM\Column(name="file_name", type="string", length=255)
     */
    private string $fileName;

    /**
     * @var string
     * @ORM\Column(name="file_path", type="string", length=255)
     */
    private string $filePath;

    /**
     * @var \DateTime
     * @ORM\Column(name="uploaded_at", type="datetime")
     */
    private \DateTime $uploadedAt;

    public function __construct()
    {
        $this->uploadedAt = new \DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getRecord(): EmployeeTrainingRecord
    {
        return $this->record;
    }

    public function setRecord(EmployeeTrainingRecord $record): void
    {
        $this->record = $record;
    }

    public function getFileName(): string
    {
        return $this->fileName;
    }

    public function setFileName(string $fileName): void
    {
        $this->fileName = $fileName;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }

    public function setFilePath(string $filePath): void
    {
        $this->filePath = $filePath;
    }

    public function getUploadedAt(): \DateTime
    {
        return $this->uploadedAt;
    }
}
