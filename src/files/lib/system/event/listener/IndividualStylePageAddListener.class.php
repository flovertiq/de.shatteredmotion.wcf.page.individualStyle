<?php

/*
 * This file is part of the "WoltLab Suite Core: Individual Style for every
 * page" package.
 *
 * (c) Florian Frantzen <shatteredmotion@icloud.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace wcf\system\event\listener;

use wcf\acp\form\PageAddForm;
use wcf\acp\form\PageEditForm;
use wcf\data\style\Style;
use wcf\system\exception\UserInputException;
use wcf\system\style\StyleHandler;
use wcf\system\WCF;

/**
 * Handles the style select field in the page forms in the acp.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class IndividualStylePageAddListener implements IParameterizedEventListener
{
    private $availableStyles = [];

    /**
     * {@inheritdoc}
     *
     * @param PageAddForm $eventObj
     */
    public function execute($eventObj, $className, $eventName, array &$parameters)
    {
        switch ($eventName) {
            case 'readFormParameters':
                $this->readFormParameters($eventObj);
                break;

            case 'validate':
                $this->validate($eventObj);
                break;

            case 'saved':
                $this->saved($eventObj);
                break;

            case 'readData':
                $this->readData($eventObj);
                break;

            case 'assignVariables':
                $this->assignVariables($eventObj);
                break;
        }
    }

    private function readFormParameters(PageAddForm $controller)
    {
        if (isset($_REQUEST['styleID'])) {
            $controller->additionalFields['styleID'] = $_REQUEST['styleID'] ?: null;
        }
    }

    private function validate(PageAddForm $controller)
    {
        if (null === $controller->additionalFields['styleID']) {
            return;
        }

        $style = new Style($controller->additionalFields['styleID']);
        if (!$style->getObjectID()) {
            throw new UserInputException('styleID');
        }
    }

    private function saved(PageAddForm $controller)
    {
        if ($controller instanceof PageEditForm) {
            return;
        }

        $controller->additionalFields['styleID'] = null;
    }

    private function readData(PageAddForm $controller)
    {
        $this->availableStyles = StyleHandler::getInstance()->getStyles();

        if ($controller instanceof PageEditForm && !array_key_exists('styleID', $controller->additionalFields)) {
            $controller->additionalFields['styleID'] = $controller->page->styleID;
        }
    }

    private function assignVariables(PageAddForm $controller)
    {
        $data = [
            'availableStyles' => $this->availableStyles,
            'styleID' => (isset($controller->additionalFields['styleID']) ? $controller->additionalFields['styleID'] : 0),
        ];

        WCF::getTPL()->assign($data);
    }
}
