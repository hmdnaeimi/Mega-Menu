<?php
\defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

$document = Factory::getApplication()->getDocument();
$wa = $document->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('mod_talashmega');
$wa->useStyle('mod_talashmega.style');
$wa->useScript('mod_talashmega.script');

$brands=$data['brands']??[];
$settings=$data['settings']??[];
?>
<div class="tlm-wrap" data-breakpoint="<?= (int)($params->get('breakpoint',$settings['breakpoint']??980)) ?>">
<nav class="tlm-nav" aria-label="<?= htmlspecialchars(Text::_('MOD_TALASHMEGA_CAR_MENU'),ENT_QUOTES,'UTF-8') ?>"><div class="tlm-nav-inner"><?php foreach($brands as $i=>$brand): ?><button type="button" class="tlm-nav-item<?= $i===0?' is-active':'' ?>" data-brand="<?= $i ?>"><?= htmlspecialchars($brand['title'],ENT_QUOTES,'UTF-8') ?><span class="tlm-chevron">⌄</span></button><?php endforeach; ?></div></nav>
<div class="tlm-panel">
<?php foreach($brands as $i=>$brand): $tabs=$brand['tabs']??[]; ?><section class="tlm-brand<?= $i===0?' is-active':'' ?>" data-brand-panel="<?= $i ?>">
<div class="tlm-tabs" role="tablist"><?php foreach($tabs as $j=>$tab): ?><button type="button" class="tlm-tab<?= $j===0?' is-active':'' ?>" data-tab="<?= $i.'-'.$j ?>" role="tab"><?= htmlspecialchars($tab['title'],ENT_QUOTES,'UTF-8') ?></button><?php endforeach; ?></div>
<div class="tlm-content"><div class="tlm-products-wrap"><?php foreach($tabs as $j=>$tab): ?><div class="tlm-products<?= $j===0?' is-active':'' ?>" data-tab-panel="<?= $i.'-'.$j ?>"><?php foreach(($tab['items']??[]) as $item): ?><a class="tlm-product" href="<?= htmlspecialchars($item['url']??'#',ENT_QUOTES,'UTF-8') ?>"><div class="tlm-product-image"><?php if(!empty($item['image'])): ?><img loading="lazy" src="<?= htmlspecialchars($item['image'],ENT_QUOTES,'UTF-8') ?>" alt="<?= htmlspecialchars($item['title'],ENT_QUOTES,'UTF-8') ?>"><?php else: ?><span class="tlm-placeholder"><?= htmlspecialchars(Text::_('MOD_TALASHMEGA_CAR'),ENT_QUOTES,'UTF-8') ?></span><?php endif; ?></div><div class="tlm-product-title"><?= htmlspecialchars($item['title'],ENT_QUOTES,'UTF-8') ?></div></a><?php endforeach; ?></div><?php endforeach; ?><a class="tlm-all" href="<?= htmlspecialchars($brand['view_all']??'#',ENT_QUOTES,'UTF-8') ?>"><?= htmlspecialchars(Text::_('MOD_TALASHMEGA_VIEW_ALL'),ENT_QUOTES,'UTF-8') ?> <span>←</span></a></div><aside class="tlm-brand-logo"><?php if(!empty($brand['logo'])): ?><img src="<?= htmlspecialchars($brand['logo'],ENT_QUOTES,'UTF-8') ?>" alt="<?= htmlspecialchars($brand['title'],ENT_QUOTES,'UTF-8') ?>"><?php else: ?><div class="tlm-logo-placeholder"><?= htmlspecialchars($brand['title'],ENT_QUOTES,'UTF-8') ?></div><?php endif; ?><strong><?= htmlspecialchars($brand['title'],ENT_QUOTES,'UTF-8') ?></strong></aside></div>
</section><?php endforeach; ?></div></div>
