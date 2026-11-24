<?php

namespace App\Repositories;

class Repository
{
	// protected (not private) so child repositories can use $this->pdo
	protected \PDO $pdo;

	public function __construct()
	{
		$host = getenv('DB_HOST');
		$dbname = getenv('DB_NAME');
		$user = getenv('DB_USER');
		$password = getenv('DB_PASSWORD');

		$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

		// \PDO: we are inside namespace App\Repositories, so plain "PDO" would mean App\Repositories\PDO.
		$this->pdo = new \PDO($dsn, $user, $password);
	}
}
