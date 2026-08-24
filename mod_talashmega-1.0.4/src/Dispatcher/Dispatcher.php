<?php
namespace TalashMega\Module\Talashmega\Site\Dispatcher;
\defined('_JEXEC') or die;
use Joomla\CMS\Dispatcher\DispatcherInterface;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Factory;
use Joomla\Registry\Registry;
class Dispatcher implements DispatcherInterface
{
    protected $module;
    protected $app;
    public function __construct(\stdClass $module, $app, $input) { $this->module=$module; $this->app=$app; }
    public function dispatch()
    {
        $params = new Registry($this->module->params);
        $menuId=(int)$params->get('menu_id',0);
        $db=Factory::getContainer()->get('Joomla\\Database\\DatabaseInterface');
        $query=$db->getQuery(true)->select('data')->from($db->quoteName('#__talashmega_menus'))->where($db->quoteName('id').'='.(int)$menuId);
        try { $data=$db->setQuery($query)->loadResult(); } catch (\Throwable $e) { $data=''; }
        $data=$data ? (json_decode($data,true) ?: []) : [];
        // Assets are registered and used in the module layout (default.php).
        // Keeping Web Asset Manager calls in the layout follows Joomla's module
        // convention and prevents the registry from being used before the module
        // media extension registry has been loaded.
        require ModuleHelper::getLayoutPath('mod_talashmega', 'default');
    }
}
