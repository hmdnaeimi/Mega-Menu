<?php
namespace TalashMega\Component\Talashmega\Site\View\Mega;
\defined('_JEXEC') or die;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;
class HtmlView extends BaseHtmlView
{
    public array $data=[];
    public function display($tpl=null): void
    {
        $id=(int)Factory::getApplication()->input->getInt('id',0);
        $db=Factory::getContainer()->get('Joomla\\Database\\DatabaseInterface');
        $query=$db->getQuery(true)->select('*')->from($db->quoteName('#__talashmega_menus'))->where($db->quoteName('id').'='.(int)$id);
        $row=$db->setQuery($query)->loadObject();
        $this->data=$row ? (json_decode($row->data,true) ?: []) : [];
        parent::display($tpl);
    }
}
