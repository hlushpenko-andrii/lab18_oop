<?php
// Шаблонізатор сайту (Рисунки 5 методички до лаби №8 (18))
// підключення шляхом створення ранніх класів
require_once "config_class.php";
require_once "article_class.php";
require_once "section_class.php";
require_once "user_class.php";
require_once "menu_class.php";
require_once "banner_class.php";
require_once "message_class.php";

abstract class Modules { // створено абстрактний клас Modules з основними функціями для роботи з блоками сайту
	protected $config;   // конфігураційні дані
	protected $article;
	protected $section;
	protected $user;
	protected $menu;
	protected $banner;
	protected $message;
	protected $data;

	public function __construct($db) { // створюємо конструктор, в який передаємо усі об'єкти бази даних
		if (session_status() == PHP_SESSION_NONE) session_start(); // для роботи з сесіями (повідомлення, реєстрація)
		$this->config  = new Config();
		$this->article = new Article($db);
		$this->section = new Section($db);
		$this->user    = new User($db);
		$this->menu    = new Menu($db);
		$this->banner  = new Banner($db);
		$this->message = new Message();
		$this->data    = $this->secureData($_GET);
	}

	// створюємо функцію, яка збирає значення елементів шаблону файлу main.tpl
	public function getContent() {
		$str["meta_title"] = $this->getTitle();
		$str["meta_desc"]  = $this->getDescription();
		$str["meta_key"]   = $this->getKeyWords();
		$str["menu"]       = $this->getMenu();
		$str["auth"]       = $this->getAuthUser();
		$str["search"]     = $this->getSearch();
		$str["banners"]    = $this->getBanners();
		$str["top"]        = $this->getTop();
		$str["middle"]     = $this->getMiddle();
		$str["bottom"]     = $this->getBottom();
		return $this->getReplaceTemplate($str, "main");
	}

	// створюємо функції-заглушки, які повертають в кінцевому випадку, що відповідають за формування контенту цих сторінок
	abstract protected function getTitle();
	abstract protected function getDescription();
	abstract protected function getKeyWords();
	abstract protected function getMiddle();

	// створюємо функцію, що формує всі пункти меню та здійснює з'єднання їх за допомогою шаблону menu_item.tpl
	protected function getMenu() {
		$menu = $this->menu->getAll();
		$text = "";
		for ($i = 0; $i < count($menu); $i++) {
			$str["name"] = $menu[$i]["name"];
			$str["link"] = $menu[$i]["link"];
			$text .= $this->getReplaceTemplate($str, "menu_item");
		}
		return $text;
	}

	// створюємо функцію, що формує форму входу на сайт
	protected function getAuthUser() {
		$str["message_auth"] = "";
		return $this->getReplaceTemplate($str, "form_auth");
	}

	// створюємо функцію, що виводить форму пошуку по сайту
	protected function getSearch() {
		return $this->getReplaceTemplate(array(), "search_form");
	}

	// створюємо функцію, що здійснює обробку банерів із бази даних
	protected function getBanners() {
		$banners = $this->banner->getAll();
		$text = "";
		for ($i = 0; $i < count($banners); $i++) {
			$str["code"] = $banners[$i]["code"];
			$text .= $this->getReplaceTemplate($str, "banner");
		}
		return $text;
	}

	// створюємо функції getTop та getBottom для контенту, який присутній на окремих сторінках сайту
	protected function getTop() {
		return "";
	}

	protected function getBottom() {
		return "";
	}

	// створюємо функцію, яка здійснює перевірку даних на коректність введення та їх екранування
	private function secureData($data) {
		foreach ($data as $key => $value) {
			if (is_array($value)) $data[$key] = $this->secureData($value); // якщо значення є масивом - обробляємо рекурсивно
			else $data[$key] = htmlspecialchars($value);
		}
		return $data;
	}

	// задана функція виведення статей сайту (Рисунок 5, рядки 94-105)
	protected function getBlogArticles($articles, $page) {
		$start = ($page - 1) * $this->config->count_blog;
		$end = (count($articles) > $start + $this->config->count_blog) ? $start + $this->config->count_blog : count($articles);
		$text = "";
		for ($i = $start; $i < $end; $i++) {
			$str["title"] = $articles[$i]["title"];
			$str["intro_text"] = $articles[$i]["intro_text"];
			$str["date"] = $this->formatDate($articles[$i]["date"]);
			$str["link_article"] = $this->config->address."?view=article&id=".$articles[$i]["id"];
			$text .= $this->getReplaceTemplate($str, "article_intro");
		}
		return $text;
	}

	// Задана функція виведення дати занесення статті до бази даних
	protected function formatDate($time) {
		return date("Y-m-d H:i:s", strtotime($time));
	}

	// задана функція виведення системних повідомлень
	protected function getMessage($message = "") {
		if ($message == "") {
			if (!isset($_SESSION["message"])) return "";
			$message = $_SESSION["message"];
			unset($_SESSION["message"]);
		}
		$str["message"] = $this->message->getText($message);
		return $this->getReplaceTemplate($str, "message_outing");
	}

	// задана функція проставляння номерів сторінок на можливості перезоку між ними: 1-ма, 2-ра чи 3-тя сторінка
	protected function getPagination($count, $count_on_page, $link) {
		$count_pages = ceil($count / $count_on_page);
		$str["number"] = 1;
		$str["link"] = $link;
		$page_link = $this->getReplaceTemplate($str, "number_page");
		$sym = (strpos($link, "?") === false) ? "?" : "&";
		for ($i = 2; $i <= $count_pages; $i++) {
			$str["number"] = $i;
			$str["link"] = $link.$sym."page=$i";
			$page_link .= $this->getReplaceTemplate($str, "number_page");
		}
		$ala["number_page"] = $page_link;
		return $this->getReplaceTemplate($ala, "pagination");
	}

	// створюємо функцію, в яку передають назву шаблону, та що повертає вміст цього шаблону
	protected function getTemplate($name) {
		$str = file_get_contents($this->config->dir_temp . $name . ".tpl");
		return str_replace("%address%", $this->config->address, $str);
	}

	// створюємо функцію, яка дозволяє перетворити всі tpl-файли, підставивши в них потрібні дані
	protected function getReplaceTemplate($str, $template) {
		return $this->getReplaceContent($str, $this->getTemplate($template));
	}

	// допоміжна функція: формує масиви для str_replace (%ключ% => значення)
	private function getReplaceContent($str, $content) {
		$search = array();
		$replace = array();
		$i = 0;
		foreach ($str as $key => $value) {
			$search[$i]  = "%" . $key . "%";
			$replace[$i] = $value;
			$i++;
		}
		return str_replace($search, $replace, $content);
	}

	// функція переадресації на іншу сторінку сайту
	protected function redirect($link) {
		header("Location: $link");
		exit;
	}

	// функція переадресації на сторінку "сторінку не знайдено"
	protected function notFound() {
		$this->redirect($this->config->address."?view=notfound");
	}
}
?>
