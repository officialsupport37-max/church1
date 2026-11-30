<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOStatement;

/**
 * Model — Abstract ORM base class.
 *
 * All application models extend this class and set the `$table` property.
 * Every query uses PDO prepared statements; column names in dynamic queries
 * are sanitized to prevent SQL injection via column name manipulation.
 *
 * Usage:
 *   class SermonModel extends \App\Core\Model {
 *       protected string $table = 'sermons';
 *   }
 */
abstract class Model
{
    /** Shared PDO instance obtained from the Database singleton. */
    protected PDO $pdo;

    /** Database table name — must be set by each concrete subclass. */
    protected string $table;

    /** Primary key column name. */
    protected string $primaryKey = 'id';

    /**
     * Obtain the shared PDO connection from the Database singleton.
     */
    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    // -------------------------------------------------------------------------
    // Public query methods
    // -------------------------------------------------------------------------

    /**
     * Find a single row by primary key.
     *
     * @param  int        $id  Primary key value.
     * @return array|null      Associative row array, or null if not found.
     */
    public function find(int $id): ?array
    {
        $pk  = $this->sanitizeColumn($this->primaryKey);
        $sql = "SELECT * FROM {$this->table} WHERE {$pk} = :pk LIMIT 1";

        $stmt = $this->query($sql, [':pk' => $id]);
        $row  = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Find all rows matching the given conditions (ANDed together).
     *
     * @param  array $conditions  Associative array of column => value pairs.
     * @return array              Array of matching rows (may be empty).
     */
    public function findBy(array $conditions): array
    {
        if (empty($conditions)) {
            return $this->findAll();
        }

        [$whereSql, $params] = $this->buildWhere($conditions);
        $sql = "SELECT * FROM {$this->table} WHERE {$whereSql}";

        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Retrieve all rows from the table with optional pagination.
     *
     * @param  int   $limit   Maximum number of rows to return (0 = no limit).
     * @param  int   $offset  Number of rows to skip.
     * @return array          Array of rows.
     */
    public function findAll(int $limit = 0, int $offset = 0): array
    {
        $sql    = "SELECT * FROM {$this->table}";
        $params = [];

        if ($limit > 0) {
            $sql           .= ' LIMIT :limit OFFSET :offset';
            $params[':limit']  = $limit;
            $params[':offset'] = $offset;
        }

        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Insert a new row and return the last insert ID.
     *
     * @param  array $data  Associative array of column => value pairs.
     * @return int          The auto-generated primary key of the new row.
     */
    public function create(array $data): int
    {
        $columns = array_map([$this, 'sanitizeColumn'], array_keys($data));
        $placeholders = array_map(static fn(string $col): string => ":{$col}", $columns);

        $colList  = implode(', ', $columns);
        $valList  = implode(', ', $placeholders);
        $sql      = "INSERT INTO {$this->table} ({$colList}) VALUES ({$valList})";

        // Build params keyed by sanitized column name
        $params = [];
        foreach (array_keys($data) as $i => $originalKey) {
            $params[":{$columns[$i]}"] = $data[$originalKey];
        }

        $this->query($sql, $params);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Update a row identified by primary key.
     *
     * @param  int   $id    Primary key value.
     * @param  array $data  Associative array of column => value pairs to update.
     * @return bool         True if at least one row was affected.
     */
    public function update(int $id, array $data): bool
    {
        $pk      = $this->sanitizeColumn($this->primaryKey);
        $setClauses = [];
        $params     = [];

        foreach ($data as $originalKey => $value) {
            $col              = $this->sanitizeColumn((string) $originalKey);
            $setClauses[]     = "{$col} = :{$col}";
            $params[":{$col}"] = $value;
        }

        $setList = implode(', ', $setClauses);
        $sql     = "UPDATE {$this->table} SET {$setList} WHERE {$pk} = :__pk";
        $params[':__pk'] = $id;

        $stmt = $this->query($sql, $params);

        return $stmt->rowCount() > 0;
    }

    /**
     * Delete a row by primary key.
     *
     * @param  int  $id  Primary key value.
     * @return bool      True if at least one row was deleted.
     */
    public function delete(int $id): bool
    {
        $pk  = $this->sanitizeColumn($this->primaryKey);
        $sql = "DELETE FROM {$this->table} WHERE {$pk} = :pk";

        $stmt = $this->query($sql, [':pk' => $id]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Count rows, optionally filtered by conditions.
     *
     * @param  array $conditions  Associative array of column => value pairs (optional).
     * @return int                Row count.
     */
    public function count(array $conditions = []): int
    {
        $sql    = "SELECT COUNT(*) FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            [$whereSql, $params] = $this->buildWhere($conditions);
            $sql .= " WHERE {$whereSql}";
        }

        $stmt = $this->query($sql, $params);

        return (int) $stmt->fetchColumn();
    }

    // -------------------------------------------------------------------------
    // Protected helpers
    // -------------------------------------------------------------------------

    /**
     * Prepare and execute a SQL statement, returning the PDOStatement.
     *
     * @param  string $sql     Parameterized SQL string.
     * @param  array  $params  Bound parameter values.
     * @return PDOStatement    Executed statement ready for fetching.
     */
    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    /**
     * Sanitize a column name by stripping any character that is not
     * alphanumeric or an underscore, preventing SQL injection via column names.
     *
     * @param  string $col  Raw column name.
     * @return string       Sanitized column name.
     */
    private function sanitizeColumn(string $col): string
    {
        return preg_replace('/[^a-zA-Z0-9_]/', '', $col);
    }

    /**
     * Build a WHERE clause and its corresponding parameter array from a
     * conditions map.  All conditions are ANDed together.
     *
     * @param  array $conditions  Associative array of column => value pairs.
     * @return array{0: string, 1: array}  [whereSql, params]
     */
    private function buildWhere(array $conditions): array
    {
        $clauses = [];
        $params  = [];

        foreach ($conditions as $originalKey => $value) {
            $col              = $this->sanitizeColumn((string) $originalKey);
            $placeholder      = ":where_{$col}";
            $clauses[]        = "{$col} = {$placeholder}";
            $params[$placeholder] = $value;
        }

        return [implode(' AND ', $clauses), $params];
    }
}
