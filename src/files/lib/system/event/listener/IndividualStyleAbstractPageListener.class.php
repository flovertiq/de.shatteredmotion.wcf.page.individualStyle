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

use wcf\system\style\StyleHandler;
use wcf\system\WCF;

/**
 * Changes the active style according to the setting of the active page.
 *
 * Notice that this event listener should be fired just before rendering the
 * page template so that error pages etc. fired in the page controller are not
 * affected by the page style.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class IndividualStyleAbstractPageListener implements IParameterizedEventListener
{
    /**
     * {@inheritdoc}
     */
    public function execute($eventObj, $className, $eventName, array &$parameters)
    {
        $page = WCF::getActivePage();
        if (null !== $page && $page->styleID) {
            StyleHandler::getInstance()->changeStyle($page->styleID, true);
        }
    }
}
