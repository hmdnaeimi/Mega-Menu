<?php
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
class TalashmegaInstallerScript
{
 public function install($parent): bool { return $this->ensureSchema(); }
 public function update($parent): bool { return $this->ensureSchema(); }
 public function uninstall($parent): bool { return true; }
 public function preflight($type,$parent): bool { return true; }
 public function postflight($type,$parent): bool { return $this->ensureSchema(); }
 private function ensureSchema(): bool {
  try {
   $db=Factory::getContainer()->get(DatabaseInterface::class);
   $db->setQuery("CREATE TABLE IF NOT EXISTS `#__talashmega_menus` (`id` int unsigned NOT NULL AUTO_INCREMENT, `title` varchar(255) NOT NULL, `alias` varchar(255) NOT NULL, `data` longtext NOT NULL, `created` datetime NOT NULL, `modified` datetime NOT NULL, PRIMARY KEY (`id`), UNIQUE KEY `idx_alias` (`alias`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")->execute();
   return true;
  } catch (\Throwable $e) { Factory::getApplication()->enqueueMessage($e->getMessage(),'error'); return false; }
 }
}
