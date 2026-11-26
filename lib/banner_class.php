<?php
// Класс обробки дій над банерами (Рисунок 8 методички)
require_once "global_class.php";

class Banner extends GlobalClass {
	public function __construct($db) {
		parent::__construct("banners", $db);
	}
}
?>
