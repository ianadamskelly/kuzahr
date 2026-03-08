<?php

namespace OrangeHRM\Training\Dao;

use OrangeHRM\Core\Dao\BaseDao;
use OrangeHRM\Entity\Course;
use OrangeHRM\Entity\TrainingSession;
use OrangeHRM\Entity\CourseMaterial;
use OrangeHRM\Entity\CertificateTemplate;
use OrangeHRM\Entity\TrainingAttachment;

class TrainingDao extends BaseDao
{
    /**
     * @param Course $course
     * @return Course
     */
    public function saveCourse(Course $course): Course
    {
        $this->persist($course);
        return $course;
    }

    /**
     * @param int $id
     * @return Course|null
     */
    public function getCourseById(int $id): ?Course
    {
        return $this->getRepository(Course::class)->findOneBy(['id' => $id]);
    }

    /**
     * @return Course[]
     */
    public function getAllCourses(): array
    {
        return $this->getRepository(Course::class)->findAll();
    }

    /**
     * @param TrainingSession $session
     * @return TrainingSession
     */
    public function saveTrainingSession(TrainingSession $session): TrainingSession
    {
        $this->persist($session);
        return $session;
    }

    /**
     * @param int $courseId
     * @return TrainingSession[]
     */
    public function getSessionsForCourse(int $courseId): array
    {
        return $this->getRepository(TrainingSession::class)->findBy(['course' => $courseId]);
    }

    /**
     * @param EmployeeTrainingRecord $record
     * @return EmployeeTrainingRecord
     */
    public function saveEmployeeTrainingRecord(EmployeeTrainingRecord $record): EmployeeTrainingRecord
    {
        $this->persist($record);
        return $record;
    }

    /**
     * @param int $empNumber
     * @return EmployeeTrainingRecord[]
     */
    public function getEmployeeTrainingRecords(int $empNumber): array
    {
        return $this->getRepository(EmployeeTrainingRecord::class)->findBy(['employee' => $empNumber]);
    }

    /**
     * @param CourseMaterial $material
     * @return CourseMaterial
     */
    public function saveCourseMaterial(CourseMaterial $material): CourseMaterial
    {
        $this->persist($material);
        return $material;
    }

    /**
     * @param int $courseId
     * @return CourseMaterial[]
     */
    public function getCourseMaterials(int $courseId): array
    {
        return $this->getRepository(CourseMaterial::class)->findBy(['course' => $courseId]);
    }

    /**
     * @param CertificateTemplate $template
     * @return CertificateTemplate
     */
    public function saveCertificateTemplate(CertificateTemplate $template): CertificateTemplate
    {
        $this->persist($template);
        return $template;
    }

    /**
     * @param int $courseId
     * @return CertificateTemplate|null
     */
    public function getCertificateTemplateByCourse(int $courseId): ?CertificateTemplate
    {
        return $this->getRepository(CertificateTemplate::class)->findOneBy(['course' => $courseId]);
    }

    /**
     * @param TrainingAttachment $attachment
     * @return TrainingAttachment
     */
    public function saveTrainingAttachment(TrainingAttachment $attachment): TrainingAttachment
    {
        $this->persist($attachment);
        return $attachment;
    }

    /**
     * @param int $recordId
     * @return TrainingAttachment[]
     */
    public function getTrainingAttachmentsForRecord(int $recordId): array
    {
        return $this->getRepository(TrainingAttachment::class)->findBy(['record' => $recordId]);
    }
}
