<?php

namespace OrangeHRM\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ohrm_training_certificate_template")
 * @ORM\Entity
 */
class CertificateTemplate
{
    /**
     * @var int
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private int $id;

    /**
     * @var Course
     * @ORM\OneToOne(targetEntity="OrangeHRM\Entity\Course")
     * @ORM\JoinColumn(name="course_id", referencedColumnName="id", onDelete="CASCADE")
     */
    private Course $course;

    /**
     * File path to the background PNG/JPG
     * @var string
     * @ORM\Column(name="background_image_path", type="string", length=255)
     */
    private string $backgroundImagePath;

    /**
     * JSON payload containing X,Y coordinates for elements like {EmployeeName}, {Date}
     * @var string|null
     * @ORM\Column(name="layout_config", type="text", nullable=true)
     */
    private ?string $layoutConfig;

    public function getId(): int
    {
        return $this->id;
    }

    public function getCourse(): Course
    {
        return $this->course;
    }

    public function setCourse(Course $course): void
    {
        $this->course = $course;
    }

    public function getBackgroundImagePath(): string
    {
        return $this->backgroundImagePath;
    }

    public function setBackgroundImagePath(string $backgroundImagePath): void
    {
        $this->backgroundImagePath = $backgroundImagePath;
    }

    public function getLayoutConfig(): ?string
    {
        return $this->layoutConfig;
    }

    public function setLayoutConfig(?string $layoutConfig): void
    {
        $this->layoutConfig = $layoutConfig;
    }
}
