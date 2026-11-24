<?php

namespace App\Repositories;

use App\Models\Article;

class ArticleRepository extends Repository implements IArticleRepository
{
	public function getAll(): array
	{
		$stmt = $this->pdo->query('SELECT * FROM articles');
		return $stmt->fetchAll(\PDO::FETCH_CLASS, Article::class);
	}

	public function get(int $id): ?Article
	{
		return null;
	}

	public function create(Article $article): void
	{
	}

	public function update(Article $article): void
	{
	}

	public function delete(int $id): void
	{
	}
}
