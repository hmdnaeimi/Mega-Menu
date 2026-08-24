<?php
namespace TalashMega\Component\Talashmega\Administrator\Controller;
\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use TalashMega\Component\Talashmega\Administrator\Model\DashboardModel;

class DisplayController extends BaseController
{
    protected $default_view = 'dashboard';

    public function sampleCreate(): void
    {
        $this->checkToken('post');
        $this->checkACL();

        try {
            /** @var DashboardModel $model */
            $model = $this->getModel('dashboard');
            $result = $model->createSampleData();
            $this->setRedirect(Route::_('index.php?option=com_talashmega&view=dashboard', false), $result['message']);
        } catch (\Throwable $e) {
            $this->setRedirect(Route::_('index.php?option=com_talashmega&view=dashboard', false), $e->getMessage(), 'error');
        }
    }

    private function checkACL(): void
    {
        if (!Factory::getApplication()->getIdentity()->authorise('core.manage', 'com_talashmega')) {
            throw new \RuntimeException(Text::_('COM_TALASHMEGA_ACCESS_DENIED'), 403);
        }
    }
}
