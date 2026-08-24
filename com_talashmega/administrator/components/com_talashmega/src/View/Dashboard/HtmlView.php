<?php
namespace TalashMega\Component\Talashmega\Administrator\View\Dashboard;
\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Factory;

class HtmlView extends BaseHtmlView
{
    public array $menus = [];
    public function display($tpl = null): void
    {
        $model = $this->getModel();
        $this->menus = $model->getMenus();
        ToolbarHelper::title('Talash Mega Menu', 'list');
        parent::display($tpl);
    }
}
