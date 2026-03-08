<?php

use OrangeHRM\Core\Traits\ServiceContainerTrait;
use OrangeHRM\Framework\Http\Request;
use OrangeHRM\Framework\PluginConfigurationInterface;

use OrangeHRM\Training\Service\TrainingService;
use OrangeHRM\Framework\Services;

class TrainingPluginConfiguration implements PluginConfigurationInterface
{
    use ServiceContainerTrait;

    const TRAINING_SERVICE = 'trainingService';

    /**
     * @inheritDoc
     */
    public function initialize(Request $request): void
    {
        $this->getContainer()->register(self::TRAINING_SERVICE, TrainingService::class);
    }
}
