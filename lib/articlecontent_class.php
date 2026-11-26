<?php
// Клас сторінки статті: виводить статтю з бази даних при натисненні на "Докладніше" (Рисунок 7 методички)
require_once "shablon_class.php";

class ArticleContent extends Modules {

	private $article_info;

	public function __construct($db) {
		parent::__construct($db);
		$this->article_info = $this->article->get($this->data["id"]);
		if (!$this->article_info) $this->notFound();
	}

	protected function getTitle() {
		return $this->article_info["title"];
	}

	protected function getDescription() {
		return $this->article_info["meta_desc"];
	}

	protected function getKeyWords() {
		return $this->article_info["meta_key"];
	}

	protected function getMiddle() {
		return $this->getArticle();
	}

	private function getArticle() {
		$str["title"] = $this->article_info["title"];
		$str["full_text"] = $this->article_info["full_text"];
		$str["date"] = $this->formatDate($this->article_info["date"]);
		return $this->getReplaceTemplate($str, "article");
	}
}
?>
