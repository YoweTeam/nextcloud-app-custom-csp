# nextcloud-app-custom-csp

中文 | [English](./README.md)

注入 CSP 指令以允许加载和报告到自定义域，博客：https://www.yow.net

可配置的 CSP 放行与自动 nonce。

推荐: https://apps.nextcloud.com/apps/jsloader
## 步骤一：拷贝插件到NextCloud根目录下，文件夹“custom_apps”

## 步骤二：添加配置NextCloud
本文使用域名例子：https://*.yowe.net
说明：即放通*.yowe.net域名所有的HTTPS加载。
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
## 步骤三：启用插件
```bash
docker exec -u 33 nextcloud php occ app:enable yowe_csp
```
## 步骤四：配置到全局模版，引入自己想要引入的脚本
#### 本次演示涉及更改四个默认布局文件，用于全局加载JS脚本：
##### ./core/templates/layout.base.php
##### ./core/templates/layout.guest.php
##### ./core/templates/layout.public.php
##### ./core/templates/layout.user.php

均于此前加入脚本：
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
        <!-- 在此引入脚本 -->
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