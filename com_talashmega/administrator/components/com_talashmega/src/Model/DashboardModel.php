<?php
namespace TalashMega\Component\Talashmega\Administrator\Model;
\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Menu;
use Joomla\CMS\Table\MenuType;
use Joomla\Database\DatabaseInterface;
use Joomla\Registry\Registry;

class DashboardModel extends BaseDatabaseModel
{
    public function getMenus(): array
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__talashmega_menus'))
            ->order($db->quoteName('id') . ' DESC');
        return $db->setQuery($query)->loadObjectList() ?: [];
    }

    public function createSampleData(): array
    {
        $db = $this->getDatabase();
        $now = Factory::getDate()->toSql();
        $data = $this->samplePayload();

        $alias = 'talashkhodro-sample';
        $query = $db->getQuery(true)
            ->select('id')
            ->from($db->quoteName('#__talashmega_menus'))
            ->where($db->quoteName('alias') . ' = ' . $db->quote($alias));
        $existingId = (int) $db->setQuery($query)->loadResult();

        if ($existingId) {
            $query = $db->getQuery(true)
                ->update($db->quoteName('#__talashmega_menus'))
                ->set($db->quoteName('title') . ' = ' . $db->quote('مگا منوی خودرو — نمونه'))
                ->set($db->quoteName('data') . ' = ' . $db->quote(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)))
                ->set($db->quoteName('modified') . ' = ' . $db->quote($now))
                ->where($db->quoteName('id') . ' = ' . $existingId);
            $db->setQuery($query)->execute();
            $menuId = $existingId;
        } else {
            $query = $db->getQuery(true)
                ->insert($db->quoteName('#__talashmega_menus'))
                ->columns([$db->quoteName('title'), $db->quoteName('alias'), $db->quoteName('data'), $db->quoteName('created'), $db->quoteName('modified')])
                ->values(implode(',', [
                    $db->quote('مگا منوی خودرو — نمونه'),
                    $db->quote($alias),
                    $db->quote(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
                    $db->quote($now),
                    $db->quote($now),
                ]));
            $db->setQuery($query)->execute();
            $menuId = (int) $db->insertid();
        }

        $menuType = $this->ensureMenuType($db);
        $rootId = $this->ensureSampleMenuItem($db, $menuType, $menuId);
        $this->ensureBrandMenuItems($db, $menuType, $rootId, $data['brands']);
        $this->ensureSampleModule($db, $menuId);

        return [
            'menu_id' => $menuId,
            'menu_type' => $menuType,
            'message' => Text::_('COM_TALASHMEGA_SAMPLE_BUILT')
        ];
    }

    private function ensureMenuType(DatabaseInterface $db): string
    {
        $type = 'talashmega';
        $query = $db->getQuery(true)->select('menutype')->from($db->quoteName('#__menu_types'))->where($db->quoteName('menutype') . ' = ' . $db->quote($type));
        if (!$db->setQuery($query)->loadResult()) {
            $table = new MenuType($db);
            $table->menutype = $type;
            $table->title = 'مگا منوی خودرو';
            $table->description = 'منوی نمونه ساخته‌شده توسط Talash Mega Menu';
            $table->store();
        }
        return $type;
    }

    private function ensureSampleMenuItem(DatabaseInterface $db, string $menuType, int $menuId): int
    {
        $link = 'index.php?option=com_talashmega&view=mega&id=' . $menuId;
        $query = $db->getQuery(true)->select('id')->from($db->quoteName('#__menu'))
            ->where($db->quoteName('menutype') . ' = ' . $db->quote($menuType))
            ->where($db->quoteName('link') . ' = ' . $db->quote($link));
        $id = (int) $db->setQuery($query)->loadResult();
        if ($id) return $id;

        $table = new Menu($db);
        $table->setLocation(1, 'last-child');
        $table->save([
            'menutype' => $menuType,
            'title' => 'مگا منوی خودرو — نمونه',
            'alias' => 'talashmega-sample',
            'path' => 'talashmega-sample',
            'link' => $link,
            'type' => 'component',
            'component_id' => $this->componentId($db),
            'language' => '*',
            'published' => 1,
            'access' => 1,
            'home' => 0,
            'params' => '{}',
        ]);
        return (int) $table->id;
    }

    private function ensureBrandMenuItems(DatabaseInterface $db, string $menuType, int $parentId, array $brands): void
    {
        foreach ($brands as $brand) {
            $alias = 'brand-' . substr(sha1($brand['title']), 0, 10);
            $brandId = $this->findMenuItemId($db, $menuType, $alias);
            if (!$brandId) {
                $table = new Menu($db);
                $table->setLocation($parentId, 'last-child');
                $table->save([
                    'menutype' => $menuType,
                    'title' => $brand['title'],
                    'alias' => $alias,
                    'path' => 'talashmega-sample/' . $alias,
                    'link' => 'index.php?option=com_talashmega&view=mega&id=' . (int) $this->findMenuId($db),
                    'type' => 'component',
                    'component_id' => $this->componentId($db),
                    'language' => '*',
                    'published' => 1,
                    'access' => 1,
                    'home' => 0,
                    'params' => '{}',
                ]);
                $brandId = (int) $table->id;
            }

            foreach (($brand['tabs'] ?? []) as $tabIndex => $tab) {
                $tabAlias = $alias . '-tab-' . ($tabIndex + 1);
                $tabId = $this->findMenuItemId($db, $menuType, $tabAlias);
                if (!$tabId) {
                    $table = new Menu($db);
                    $table->setLocation($brandId, 'last-child');
                    $table->save([
                        'menutype' => $menuType,
                        'title' => $tab['title'],
                        'alias' => $tabAlias,
                        'path' => 'talashmega-sample/' . $alias . '/' . $tabAlias,
                        'link' => '#',
                        'type' => 'url',
                        'component_id' => 0,
                        'language' => '*',
                        'published' => 1,
                        'access' => 1,
                        'home' => 0,
                        'params' => '{}',
                    ]);
                    $tabId = (int) $table->id;
                }
                foreach (($tab['items'] ?? []) as $itemIndex => $item) {
                    $itemAlias = $tabAlias . '-item-' . ($itemIndex + 1);
                    if ($this->findMenuItemId($db, $menuType, $itemAlias)) continue;
                    $table = new Menu($db);
                    $table->setLocation($tabId, 'last-child');
                    $table->save([
                        'menutype' => $menuType,
                        'title' => $item['title'],
                        'alias' => $itemAlias,
                        'path' => 'talashmega-sample/' . $alias . '/' . $tabAlias . '/' . $itemAlias,
                        'link' => !empty($item['url']) && $item['url'] !== '#' ? $item['url'] : '#',
                        'type' => 'url',
                        'component_id' => 0,
                        'language' => '*',
                        'published' => 1,
                        'access' => 1,
                        'home' => 0,
                        'params' => '{}',
                    ]);
                }
            }
        }
    }

    private function findMenuItemId(DatabaseInterface $db, string $menuType, string $alias): int
    {
        $query = $db->getQuery(true)->select('id')->from($db->quoteName('#__menu'))
            ->where($db->quoteName('menutype') . ' = ' . $db->quote($menuType))
            ->where($db->quoteName('alias') . ' = ' . $db->quote($alias));
        return (int) $db->setQuery($query)->loadResult();
    }

    private function findMenuId(DatabaseInterface $db): int
    {
        $query = $db->getQuery(true)->select('id')->from($db->quoteName('#__talashmega_menus'))->where($db->quoteName('alias') . ' = ' . $db->quote('talashkhodro-sample'));
        return (int) $db->setQuery($query)->loadResult();
    }

    private function componentId(DatabaseInterface $db): int
    {
        $query = $db->getQuery(true)->select('extension_id')->from($db->quoteName('#__extensions'))->where($db->quoteName('element') . ' = ' . $db->quote('com_talashmega'))->where($db->quoteName('type') . ' = ' . $db->quote('component'));
        return (int) $db->setQuery($query)->loadResult();
    }

    private function ensureSampleModule(DatabaseInterface $db, int $menuId): void
    {
        $query = $db->getQuery(true)->select('id')->from($db->quoteName('#__modules'))->where($db->quoteName('module') . ' = ' . $db->quote('mod_talashmega'))->where($db->quoteName('title') . ' = ' . $db->quote('مگا منوی خودرو — نمونه'));
        $moduleId = (int) $db->setQuery($query)->loadResult();
        $params = json_encode(['menu_id' => $menuId, 'breakpoint' => 980], JSON_UNESCAPED_UNICODE);
        if (!$moduleId) {
            $query = $db->getQuery(true)->insert($db->quoteName('#__modules'))
                ->columns([$db->quoteName('title'), $db->quoteName('note'), $db->quoteName('content'), $db->quoteName('ordering'), $db->quoteName('position'), $db->quoteName('published'), $db->quoteName('module'), $db->quoteName('access'), $db->quoteName('showtitle'), $db->quoteName('params'), $db->quoteName('client_id'), $db->quoteName('language')])
                ->values(implode(',', [$db->quote('مگا منوی خودرو — نمونه'), $db->quote('نمونه ساخته‌شده توسط Talash Mega Menu'), $db->quote(''), 0, $db->quote('menu'), 1, $db->quote('mod_talashmega'), 1, 0, $db->quote($params), 0, $db->quote('*')]));
            $db->setQuery($query)->execute();
            $moduleId = (int) $db->insertid();
        } else {
            $query = $db->getQuery(true)->update($db->quoteName('#__modules'))->set($db->quoteName('params') . ' = ' . $db->quote($params))->set($db->quoteName('published') . ' = 1')->where($db->quoteName('id') . ' = ' . $moduleId);
            $db->setQuery($query)->execute();
        }
        $db->setQuery($db->getQuery(true)->delete($db->quoteName('#__modules_menu'))->where($db->quoteName('moduleid') . ' = ' . $moduleId))->execute();
        $query = $db->getQuery(true)->insert($db->quoteName('#__modules_menu'))->columns(['moduleid','menuid'])->values($moduleId . ',0');
        $db->setQuery($query)->execute();
    }

    private function samplePayload(): array
    {
        $img = 'https://talashkhodro.com/wp-content/uploads/2025/07/';
        return [
            'settings' => ['breakpoint'=>980,'direction'=>'rtl','container_width'=>1024,'background'=>'#ffffff','nav_background'=>'#0c213c','accent'=>'#e71f2f'],
            'brands' => [
                ['title'=>'مدیران خودرو','logo'=>'https://talashkhodro.com/wp-content/uploads/2026/07/cropped-Logo-main-150x142.png','view_all'=>'https://talashkhodro.com/product-category/cars/modiran/mvm/','tabs'=>[
                    ['title'=>'MVM','items'=>[
                        ['title'=>'MVM Arrizo 5 FL','image'=>'https://talashkhodro.com/wp-content/uploads/2025/10/Arrizo5-FL.png','url'=>'https://talashkhodro.com/product/arrizo5-fl/'],
                        ['title'=>'MVM X22 Pro MT','image'=>$img.'jptfnoawmz6zls2etm5l-300x300.webp','url'=>'https://talashkhodro.com/product/mvm-x22-pro-mt/'],
                        ['title'=>'MVM X33 Cross CVT','image'=>'https://talashkhodro.com/wp-content/uploads/2026/08/X33-300x300.webp','url'=>'https://talashkhodro.com/product/mvm-x33-cross-cvt/'],
                        ['title'=>'MVM X5','image'=>'https://talashkhodro.com/wp-content/uploads/2025/10/MVM-X5.png','url'=>'https://talashkhodro.com/product/mvm-x5/'],
                        ['title'=>'MVM X55 Pro','image'=>$img.'npls0887nyhxanv3i9xb-300x300.webp','url'=>'https://talashkhodro.com/product/mvm-x55-pro/'],
                        ['title'=>'M5 PRO','image'=>$img.'lqdctwpnu417vavfkzfx-300x300.webp','url'=>'https://talashkhodro.com/product/m5-pro/']
                    ]],
                    ['title'=>'فونیکس','items'=>[['title'=>'FX AWD','image'=>'https://talashkhodro.com/wp-content/uploads/2025/10/FX-AWD.png','url'=>'https://talashkhodro.com/product/fx-awd/'],['title'=>'فونیکس Z8 G1','image'=>'https://talashkhodro.com/wp-content/uploads/2025/10/985.png','url'=>'#'],['title'=>'فونیکس Z6 GT','image'=>'https://talashkhodro.com/wp-content/uploads/2025/07/dicdohxcz3cewqhjlw5t-300x300.webp','url'=>'#']]],
                    ['title'=>'اکستریم','items'=>[['title'=>'محصولات اکستریم','image'=>'https://talashkhodro.com/wp-content/uploads/2025/10/FX-AWD.png','url'=>'#']]]
                ]],
                ['title'=>'گروه بهمن','logo'=>'','view_all'=>'#','tabs'=>[['title'=>'سواری','items'=>[['title'=>'دیگنیتی','image'=>'','url'=>'#'],['title'=>'فیدلیتی','image'=>'','url'=>'#'],['title'=>'رسپکت','image'=>'','url'=>'#']]],['title'=>'پیکاپ','items'=>[['title'=>'G9','image'=>'','url'=>'#']]]]],
                ['title'=>'لاماری','logo'=>'','view_all'=>'#','tabs'=>[['title'=>'لاماری','items'=>[['title'=>'لاماری ایما','image'=>'https://talashkhodro.com/wp-content/uploads/2025/07/d4xtp7dxk0b6gd7tohx3-300x300.webp','url'=>'#'],['title'=>'لاماری ایما HEV','image'=>'https://talashkhodro.com/wp-content/uploads/2025/07/d4xtp7dxk0b6gd7tohx3-300x300.webp','url'=>'https://talashkhodro.com/product/lamari-eama-hybrid/']]]]],
                ['title'=>'میتسوبیشی','logo'=>'','view_all'=>'#','tabs'=>[['title'=>'میتسوبیشی','items'=>[['title'=>'Outlander','image'=>'','url'=>'#'],['title'=>'Eclipse Cross','image'=>'','url'=>'#']]]]],
                ['title'=>'سایپا','logo'=>'','view_all'=>'#','tabs'=>[['title'=>'محصولات سایپا','items'=>[['title'=>'شاهین','image'=>'','url'=>'#'],['title'=>'اطلس','image'=>'','url'=>'#'],['title'=>'سهند','image'=>'','url'=>'#']]]]],
                ['title'=>'تویوتا','logo'=>'','view_all'=>'#','tabs'=>[['title'=>'تویوتا','items'=>[['title'=>'RAV4','image'=>'','url'=>'#'],['title'=>'Corolla','image'=>'','url'=>'#'],['title'=>'Frontlander','image'=>'','url'=>'#']]]]],
                ['title'=>'نیسان','logo'=>'','view_all'=>'#','tabs'=>[['title'=>'نیسان','items'=>[['title'=>'Kicks','image'=>'','url'=>'#'],['title'=>'X-Trail','image'=>'','url'=>'#'],['title'=>'Sylphy Hybrid','image'=>'','url'=>'#']]]]],
                ['title'=>'هیوندای','logo'=>'','view_all'=>'#','tabs'=>[['title'=>'هیوندای','items'=>[['title'=>'Elantra','image'=>'','url'=>'#'],['title'=>'Tucson','image'=>'','url'=>'#'],['title'=>'IONIQ 5','image'=>'https://talashkhodro.com/wp-content/uploads/2025/07/xegp3wapdw8z0uuc38cd-300x300.webp','url'=>'#']]]]],
                ['title'=>'کیا','logo'=>'','view_all'=>'#','tabs'=>[['title'=>'کیا','items'=>[['title'=>'K5','image'=>'https://talashkhodro.com/wp-content/uploads/2025/07/tfrygwatjd1ctanzused-300x300.webp','url'=>'https://talashkhodro.com/product/kia-k5/'],['title'=>'Sportage','image'=>'','url'=>'#']]]]],
                ['title'=>'گک','logo'=>'','view_all'=>'#','tabs'=>[['title'=>'GAC','items'=>[['title'=>'Emkoo Hybrid','image'=>'','url'=>'#'],['title'=>'Empow Hybrid','image'=>'','url'=>'#']]]]],
                ['title'=>'متفرقه','logo'=>'','view_all'=>'#','tabs'=>[['title'=>'سایر برندها','items'=>[['title'=>'محصولات متفرقه','image'=>'','url'=>'#']]]]]
            ]
        ];
    }
}
