<?php

namespace OrangeHRM\Training\Controller;

use OrangeHRM\Core\Controller\AbstractVueController;
use OrangeHRM\Core\Vue\Component;
use OrangeHRM\Framework\Http\Request;

class DesignCertificateController extends AbstractVueController
{
    /**
     * @inheritDoc
     */
    public function preRender(Request $request): void
    {
        $component = new Component('design-certificate');
        
        // Pass course id to the frontend component
        $courseId = $request->get('courseId');
        if ($courseId) {
            $component->setProp('courseId', (int)$courseId);
        }

        $this->setComponent($component);
    }
}
