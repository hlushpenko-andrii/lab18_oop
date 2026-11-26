<?php
// Клас сторінки розділу: виводить статті, що належать до певного розділу (Рисунок 4 методички)
require_once "shablon_class.php";

class SectionContent extends Modules {

	private $articles;
	private $section_info;
	private $page;
	private $count_pages;

	public function __construct($db) {
		parent::__construct($db);
		$this->articles = $this->article->getAllOnSectionID($this->data["id"]);
		$this->section_info = $this->section->get($this->data["id"]);
		if (!$this->section_info) $this->notFound();
		$this->page = (isset($this->data["page"])) ? $this->data["page"] : 1;
		if ($this->page <= 0) $this->notFound();
		$this->count_pages = ceil(count($this->articles) / $this->config->count_blog);
		if ($this->page > $this->count_pages) $this->notFound();
	}

	protected function getTitle() {
		if ($this->page > 1) return $this->section_info["title"]." - Сторінка ".$this->page;
		else return $this->section_info["title"];
	}

	protected function getDescription() {
		return $this->section_info["meta_desc"];
	}

	protected function getKeyWords() {
		return $this->section_info["meta_key"];
	}

	protected function getTop() {
		$str["title"] = $this->section_info["title"];
		$str["description"] = $this->section_info["description"];
		return $this->getReplaceTemplate($str, "section");
	}

	protected function getMiddle() {
		return $this->getBlogArticles($this->articles, $this->page);
	}

	protected function getBottom() {
		return $this->getPagination(count($this->articles), $this->config->count_blog, $this->config->address."?view=section&id=".$this->data["id"]);
	}
}
?>
