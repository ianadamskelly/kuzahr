<?php

namespace OrangeHRM\Training\Api;

use OrangeHRM\Core\Api\AbstractAPI;
use OrangeHRM\Training\Service\TrainingService;
use OrangeHRM\Entity\TrainingAttachment;

class TrainingAttachmentAPI extends AbstractAPI
{
    protected TrainingService $trainingService;

    public function getTrainingService(): TrainingService
    {
        if (!isset($this->trainingService)) {
            $this->trainingService = $this->getContainer()->get(\TrainingPluginConfiguration::TRAINING_SERVICE);
        }
        return $this->trainingService;
    }

    /**
     * GET /api/v2/training/records/{recordId}/attachments
     * @param int $recordId
     */
    public function getRecordAttachments(int $recordId): array
    {
        $attachments = $this->getTrainingService()->getTrainingAttachmentsForRecord($recordId);
        return array_map(function (TrainingAttachment $attachment) {
            return [
                'id' => $attachment->getId(),
                'fileName' => $attachment->getFileName(),
                'filePath' => $attachment->getFilePath(),
                'uploadedAt' => $attachment->getUploadedAt()->format('Y-m-d H:i:s')
            ];
        }, $attachments);
    }
}
