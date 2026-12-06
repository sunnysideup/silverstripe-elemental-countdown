<?php

declare(strict_types=1);

namespace Dynamic\Elements\CountDown\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\View\Requirements;

/**
 * Class LeftAndMainExtension.
 */
class LeftAndMainExtension extends Extension
{
    public function onInit()
    {
        Requirements::css('dynamic/silverstripe-elemental-countdown: icons/icons.css');
    }
}
