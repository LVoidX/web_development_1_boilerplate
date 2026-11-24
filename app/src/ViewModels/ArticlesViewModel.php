<?php

namespace App\ViewModels;

use App\Models\Article;

class ArticlesViewModel
{
	public string $title;

	/** @var Article[] */
	public array $articles;

	public function __construct(string $title, array $articles)
	{
		$this->title = $title;
		$this->articles = $articles;
	}
}
