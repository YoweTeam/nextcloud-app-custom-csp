<?php

declare(strict_types=1);

namespace OCA\YoweCSP\AppInfo;

use OCA\YoweCSP\Listener\AddCspListener;
use OCP\AppFramework\App;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\Security\CSP\AddContentSecurityPolicyEvent;

class Application extends App {
	public const APP_ID = 'yowe_csp';

	public function __construct(array $urlParams = []) {
		parent::__construct(self::APP_ID, $urlParams);
		$container = $this->getContainer();
		/** @var IEventDispatcher $dispatcher */
		$dispatcher = $container->get(IEventDispatcher::class);
		$dispatcher->addListenerTyped(AddContentSecurityPolicyEvent::class, function (AddContentSecurityPolicyEvent $event) use ($container) {
			$listener = $container->query(AddCspListener::class);
			$listener->handle($event);
		});
	}
}


