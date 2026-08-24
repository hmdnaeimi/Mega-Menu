<?php
\defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;
HTMLHelper::_('behavior.formvalidator');
$token = HTMLHelper::_('form.token');
?>
<style>
.tlm-admin{font-family:Tahoma,Arial,sans-serif;direction:rtl}.tlm-hero{background:linear-gradient(135deg,#0c213c,#15375e);border-radius:18px;padding:28px;color:#fff;margin-bottom:20px;box-shadow:0 12px 35px rgba(12,33,60,.18)}.tlm-hero h2{margin:0 0 8px;font-size:26px}.tlm-hero p{margin:0;opacity:.84;line-height:1.9}.tlm-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}.tlm-card{background:#fff;border:1px solid #e8edf3;border-radius:16px;padding:20px;box-shadow:0 8px 24px rgba(0,0,0,.05)}.tlm-card h3{margin:0 0 8px}.tlm-card p{color:#687588;line-height:1.8}.tlm-button{display:inline-flex;align-items:center;gap:8px;border:0;border-radius:10px;background:#e71f2f;color:#fff;padding:11px 17px;text-decoration:none;cursor:pointer;font-weight:700}.tlm-button.secondary{background:#0c213c}.tlm-preview{margin-top:20px;border-radius:18px;overflow:hidden;border:1px solid #dce4ec;background:#f5f7f9}.tlm-preview-nav{background:#0c213c;color:#fff;display:flex;gap:5px;align-items:center;justify-content:center;flex-wrap:wrap;padding:14px}.tlm-preview-nav span{padding:9px 13px;border-radius:9px}.tlm-preview-nav span:first-child{background:rgba(255,255,255,.12)}.tlm-preview-body{min-height:250px;display:flex;gap:24px;align-items:center;padding:28px}.tlm-preview-tabs{display:flex;gap:8px;justify-content:center;flex:1}.tlm-preview-tabs span{background:#fff;border:1px solid #e1e6ec;border-radius:20px;padding:8px 15px}.tlm-preview-logo{width:190px;text-align:center;font-size:22px;font-weight:800;color:#0c213c}.tlm-items{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;flex:2}.tlm-item{background:#fff;border-radius:14px;padding:12px;text-align:center;border:1px solid #e8edf3}.tlm-item .car{height:75px;display:flex;align-items:center;justify-content:center;color:#a6b0bb;font-size:28px}.tlm-item strong{color:#17375e}.tlm-note{margin-top:12px;color:#66758a;font-size:13px}.tlm-table{margin-top:20px;background:#fff;border:1px solid #e8edf3;border-radius:16px;overflow:hidden}.tlm-table table{width:100%;border-collapse:collapse}.tlm-table th,.tlm-table td{padding:13px 15px;border-bottom:1px solid #edf1f5;text-align:right}.tlm-table th{background:#f8fafc}.tlm-pill{display:inline-block;padding:5px 9px;border-radius:20px;background:#eef3f8;color:#34516f;font-size:12px}
@media(max-width:900px){.tlm-grid{grid-template-columns:1fr}.tlm-preview-body{flex-direction:column}.tlm-items{width:100%}}
</style>
<div class="tlm-admin">
  <div class="tlm-hero">
    <h2><?= Text::_('COM_TALASHMEGA_DASHBOARD_TITLE') ?></h2>
    <p><?= Text::_('COM_TALASHMEGA_DASHBOARD_DESC') ?></p>
  </div>
  <div class="tlm-grid">
    <div class="tlm-card"><h3><?= Text::_('COM_TALASHMEGA_SAMPLE_TITLE') ?></h3><p><?= Text::_('COM_TALASHMEGA_SAMPLE_DESC') ?></p><form method="post" action="index.php?option=com_talashmega&task=display.sampleCreate"><button class="tlm-button" type="submit" ><?= Text::_('COM_TALASHMEGA_SAMPLE_BUTTON') ?></button><?= $token ?></form></div>
    <div class="tlm-card"><h3><?= Text::_('COM_TALASHMEGA_DATA_TITLE') ?></h3><p><?= Text::_('COM_TALASHMEGA_DATA_DESC') ?></p><span class="tlm-pill"><?= Text::_('COM_TALASHMEGA_RTL_RESPONSIVE') ?></span> <span class="tlm-pill"><?= Text::_('COM_TALASHMEGA_HOVER_CLICK') ?></span></div>
    <div class="tlm-card"><h3><?= Text::_('COM_TALASHMEGA_DEPLOY_TITLE') ?></h3><p><?= Text::_('COM_TALASHMEGA_DEPLOY_DESC') ?></p><a class="tlm-button secondary" href="index.php?option=com_modules&view=modules&client_id=0"><?= Text::_('COM_TALASHMEGA_MANAGE_MODULES') ?></a></div>
  </div>
  <div class="tlm-preview">
    <div class="tlm-preview-nav"><span>مدیران خودرو</span><span>گروه بهمن</span><span>لاماری</span><span>میتسوبیشی</span><span>سایپا</span><span>تویوتا</span><span>نیسان</span><span>هیوندای</span><span>کیا</span><span>گک</span><span>متفرقه</span></div>
    <div class="tlm-preview-body">
      <div class="tlm-items"><div class="tlm-item"><div class="car">◼</div><strong>MVM Arrizo 5 FL</strong></div><div class="tlm-item"><div class="car">◼</div><strong>MVM X22 Pro MT</strong></div><div class="tlm-item"><div class="car">◼</div><strong>MVM X33 Cross CVT</strong></div><div class="tlm-item"><div class="car">◼</div><strong>MVM X5</strong></div><div class="tlm-item"><div class="car">◼</div><strong>MVM X55 Pro</strong></div><div class="tlm-item"><div class="car">◼</div><strong>M5 PRO</strong></div></div>
      <div class="tlm-preview-logo">MVM<br><small>مدیران خودرو</small></div>
    </div>
    <div class="tlm-preview-tabs"><span>MVM</span><span>فونیکس</span><span>اکستریم</span></div>
    <div style="text-align:center;padding:14px;font-weight:700;color:#0c213c">← مشاهده همه</div>
  </div>
  <div class="tlm-table">
    <h3 style="padding:16px 16px 0"><?= Text::_('COM_TALASHMEGA_TABLE_TITLE') ?></h3><table><thead><tr><th><?= Text::_('COM_TALASHMEGA_TABLE_TITLE_COL') ?></th><th><?= Text::_('COM_TALASHMEGA_TABLE_ALIAS') ?></th><th><?= Text::_('COM_TALASHMEGA_TABLE_MODIFIED') ?></th></tr></thead><tbody>
    <?php if (!$this->menus): ?><tr><td colspan="3"><?= Text::_('COM_TALASHMEGA_NO_DATA') ?></td></tr><?php else: foreach($this->menus as $menu): ?><tr><td><b><?= htmlspecialchars($menu->title, ENT_QUOTES, 'UTF-8') ?></b></td><td><code><?= htmlspecialchars($menu->alias, ENT_QUOTES, 'UTF-8') ?></code></td><td><?= htmlspecialchars($menu->modified, ENT_QUOTES, 'UTF-8') ?></td></tr><?php endforeach; endif; ?>
    </tbody></table>
  </div>
</div>
