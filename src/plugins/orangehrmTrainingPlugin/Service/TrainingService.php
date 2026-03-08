<?php

namespace OrangeHRM\Training\Service;

use OrangeHRM\Training\Dao\TrainingDao;
use OrangeHRM\Entity\Course;
use OrangeHRM\Entity\TrainingSession;
use OrangeHRM\Entity\CourseMaterial;
use OrangeHRM\Entity\CertificateTemplate;
use OrangeHRM\Entity\TrainingAttachment;

class TrainingService
{
    protected TrainingDao $trainingDao;

    public function getTrainingDao(): TrainingDao
    {
        return $this->trainingDao ??= new TrainingDao();
    }

    public function saveCourse(Course $course): Course
    {
        return $this->getTrainingDao()->saveCourse($course);
    }

    public function getCourseById(int $id): ?Course
    {
        return $this->getTrainingDao()->getCourseById($id);
    }

    public function getAllCourses(): array
    {
        return $this->getTrainingDao()->getAllCourses();
    }

    public function saveTrainingSession(TrainingSession $session): TrainingSession
    {
        return $this->getTrainingDao()->saveTrainingSession($session);
    }

    public function getSessionsForCourse(int $courseId): array
    {
        return $this->getTrainingDao()->getSessionsForCourse($courseId);
    }

    public function saveEmployeeTrainingRecord(EmployeeTrainingRecord $record): EmployeeTrainingRecord
    {
        return $this->getTrainingDao()->saveEmployeeTrainingRecord($record);
    }

    public function getEmployeeTrainingRecords(int $empNumber): array
    {
        return $this->getTrainingDao()->getEmployeeTrainingRecords($empNumber);
    }

    public function saveCourseMaterial(CourseMaterial $material): CourseMaterial
    {
        return $this->getTrainingDao()->saveCourseMaterial($material);
    }

    public function getCourseMaterials(int $courseId): array
    {
        return $this->getTrainingDao()->getCourseMaterials($courseId);
    }

    public function saveCertificateTemplate(CertificateTemplate $template): CertificateTemplate
    {
        return $this->getTrainingDao()->saveCertificateTemplate($template);
    }

    public function getCertificateTemplateByCourse(int $courseId): ?CertificateTemplate
    {
        return $this->getTrainingDao()->getCertificateTemplateByCourse($courseId);
    }

    public function saveTrainingAttachment(TrainingAttachment $attachment): TrainingAttachment
    {
        return $this->getTrainingDao()->saveTrainingAttachment($attachment);
    }

    public function getTrainingAttachmentsForRecord(int $recordId): array
    {
        return $this->getTrainingDao()->getTrainingAttachmentsForRecord($recordId);
    }
}
