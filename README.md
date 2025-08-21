# nextcloud-app-custom-csp

English | [中文](./README.zh-cn.md)

Inject CSP directives to allow loading and reporting to custom domains. Blog: `https://www.yow.net`

Configurable CSP allowlists with automatic nonce.

Recommend: https://apps.nextcloud.com/apps/jsloader
## Step 1: Copy the app to the Nextcloud root under folder "custom_apps"

## Step 2: Add Nextcloud configuration
Example domain used below: https://*.yowe.net
Explanation: allow all HTTPS loads under the domain pattern *.yowe.net.
```php
<?php
$CONFIG = array (
  // yowe_csp config
  'custom_head_csp_script' => 
  array (
    0 => 'https://*.yowe.net',
  ),
  'custom_head_csp_connect' => 
  array (
    0 => 'https://*.yowe.net',
  ),
  // system config
  // ....
);
```
## Step 3: Enable the app
```bash
docker exec -u 33 nextcloud php occ app:enable yowe_csp
```
## Step 4: Add to global templates to include the script you want
#### This demo involves changing four default layout files to load a JS globally:
##### ./core/templates/layout.base.php
##### ./core/templates/layout.guest.php
##### ./core/templates/layout.public.php
##### ./core/templates/layout.user.php

Insert the script here:
```html
<!DOCTYPE html>
<html class="ng-csp" data-placeholder-focus="false" lang="<?php p($_['language']); ?>" data-locale="<?php p($_['locale']); ?>" translate="no" >
	<head data-requesttoken="<?php p($_['requesttoken']); ?>">
		<meta charset="utf-8">
		<title>
		<?php p($theme->getTitle()); ?>
		</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0<?php if (isset($_['viewport_maximum_scale'])) {
			p(', maximum-scale=' . $_['viewport_maximum_scale']);
		} ?>">
		<meta name="theme-color" content="<?php p($theme->getColorPrimary()); ?>">
		<meta name="csp-nonce" nonce="<?php p($_['cspNonce']); /* Do not pass into "content" to prevent exfiltration */ ?>">
		<link rel="icon" href="<?php print_unescaped(image_path('core', 'favicon.ico')); /* IE11+ supports png */ ?>">
		<link rel="apple-touch-icon" href="<?php print_unescaped(image_path('core', 'favicon-touch.png')); ?>">
		<link rel="mask-icon" sizes="any" href="<?php print_unescaped(image_path('core', 'favicon-mask.svg')); ?>" color="<?php p($theme->getColorPrimary()); ?>">
		<?php emit_css_loading_tags($_); ?>
		<?php emit_script_loading_tags($_); ?>
		<?php print_unescaped($_['headers']); ?>
		<!-- Add your script here -->
		<script defer src="https://umami.yowe.net/script.js" data-website-id="xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"></script>
	</head>
	<body id="body-public" class="layout-base">
		<?php include 'layout.noscript.warning.php'; ?>
		<?php include 'layout.initial-state.php'; ?>
		<div id="content" class="app-public" role="main">
			<?php print_unescaped($_['content']); ?>
		</div>
	</body>
</html>
```