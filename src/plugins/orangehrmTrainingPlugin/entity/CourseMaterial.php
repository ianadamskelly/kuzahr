<?php

namespace OrangeHRM\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ohrm_training_course_material")
 * @ORM\Entity
 */
class CourseMaterial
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
     * @ORM\ManyToOne(targetEntity="OrangeHRM\Entity\Course")
     * @ORM\JoinColumn(name="course_id", referencedColumnName="id", onDelete="CASCADE")
     */
    private Course $course;

    /**
     * @var string
     * @ORM\Column(name="title", type="string", length=255)
     */
    private string $title;

    /**
     * @var string|null
     * @ORM\Column(name="description", type="text", nullable=true)
     */
    private ?string $description;

    /**
     * Type could be 'PDF', 'VideoLink', 'Document'
     * @var string
     * @ORM\Column(name="material_type", type="string", length=50, options={"default": "Document"})
     */
    private string $materialType = 'Document';

    /**
     * Can hold either a URL (for videos) or a file path identifier
     * @var string
     * @ORM\Column(name="content", type="text")
     */
    private string $content;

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

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getMaterialType(): string
    {
        return $this->materialType;
    }

    public function setMaterialType(string $materialType): void
    {
        $this->materialType = $materialType;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }
}
