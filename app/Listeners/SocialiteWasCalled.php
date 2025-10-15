<?php

namespace App\Listeners;

use SocialiteProviders\Manager\SocialiteWasCalled;

class MicrosoftSocialiteListener
{
    /**
     * Handle the event.
     *
     * @param \SocialiteProviders\Manager\SocialiteWasCalled $event
     * @return void
     */
    public function handle(SocialiteWasCalled $event)
    {
        $event->extendSocialite('microsoft', \SocialiteProviders\Microsoft\Provider::class);
    }
}
