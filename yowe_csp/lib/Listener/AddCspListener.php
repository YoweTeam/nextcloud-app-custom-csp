<?php

declare(strict_types=1);

namespace OCA\YoweCSP\Listener;

use OC\Security\CSP\ContentSecurityPolicy;
use OCP\IConfig;
use OCP\Security\CSP\AddContentSecurityPolicyEvent;

class AddCspListener {
	public function __construct(private IConfig $config) {}

	public function handle(AddContentSecurityPolicyEvent $event): void {
		$policy = new ContentSecurityPolicy();

		$scriptDomains = $this->config->getSystemValue('custom_head_csp_script', ['https://*.yowe.net']);
		$connectDomains = $this->config->getSystemValue('custom_head_csp_connect', ['https://*.yowe.net']);
		if (!\is_array($scriptDomains)) { $scriptDomains = ['https://*.yowe.net']; }
		if (!\is_array($connectDomains)) { $connectDomains = ['https://*.yowe.net']; }
		foreach (array_unique($scriptDomains) as $d) {
			if (\is_string($d) && $d !== '') {
				$policy->addAllowedScriptDomain($d);
			}
		}
		foreach (array_unique($connectDomains) as $d) {
			if (\is_string($d) && $d !== '') {
				$policy->addAllowedConnectDomain($d);
			}
		}

		$policy->useStrictDynamicOnScripts(false);
		$event->addPolicy($policy);
	}
}


