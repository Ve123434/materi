<?php
/*
 * Class QueryBuilder
 * Sesuai dengan materi M10 - Halaman 5, 6, 8
 * Ini adalah class utama yang akan kita gunakan di Model.
 */
class QueryBuilder
{
    private PDO $pdo;
    private string $table;
    private string $query;
    private array $bindings = [];
    private array $joins = [];
    private array $wheres = [];
    private string $orderBy = '';

    public function __construct()
    {
        $this->pdo = Database::getConnection();
        $this->reset();
    }
    
    // Mereset state query builder
    private function reset(): void
    {
        $this->table = '';
        $this->query = '';
        $this->bindings = [];
        $this->joins = [];
        $this->wheres = [];
        $this->orderBy = '';
    }

    // Menentukan tabel [cite: 54, 55]
    public function table(string $table): self
    {
        $this->reset(); // Reset setiap kali tabel baru dipilih
        $this->table = $table;
        return $this;
    }

    // Membangun query SELECT [cite: 54, 55]
    public function select(array $columns = ['*']): self
    {
        $columnsList = implode(', ', $columns);
        $this->query = "SELECT $columnsList FROM {$this->table}";
        return $this;
    }

    // Menambahkan JOIN (dari M10 Halaman 8) 
    public function join(string $table, string $column1, string $operator, string $column2): self
    {
        $this->joins[] = " JOIN $table ON $column1 $operator $column2";
        return $this;
    }

    // Menambahkan WHERE [cite: 54, 55]
    public function where(string $column, string $operator, mixed $value): self
    {
        $placeholder = ":where_" . count($this->bindings);
        $this->wheres[] = "$column $operator $placeholder";
        $this->bindings[$placeholder] = $value;
        return $this;
    }
    
    // Menambahkan ORDER BY
    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->orderBy = " ORDER BY $column $direction";
        return $this;
    }

    // Menggabungkan semua klausa (SELECT, JOIN, WHERE, ORDER BY)
    private function buildQuery(): string
    {
        $sql = $this->query;

        if (!empty($this->joins)) {
            $sql .= implode(' ', $this->joins);
        }

        if (!empty($this->wheres)) {
            $sql .= " WHERE " . implode(' AND ', $this->wheres);
        }
        
        $sql .= $this->orderBy;
        
        return $sql;
    }

    // Menjalankan query SELECT dan mengambil semua hasil [cite: 56, 57]
    public function get(): array
    {
        $sql = $this->buildQuery();
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        return $stmt->fetchAll();
    }

    // Menjalankan query SELECT dan mengambil 1 hasil
    public function first(): ?array
    {
        $sql = $this->buildQuery() . " LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        $result = $stmt->fetch();
        return $result === false ? null : $result;
    }

    // Menjalankan INSERT [cite: 54, 55]
    public function insert(array $data): bool
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_map(fn($col) => ":$col", array_keys($data)));
        
        $this->query = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        
        // Buat bindings
        foreach ($data as $key => $value) {
            $this->bindings[":$key"] = $value;
        }

        $stmt = $this->pdo->prepare($this->query);
        return $stmt->execute($this->bindings);
    }

    // Menjalankan UPDATE [cite: 56, 57] (Versi perbaikan)
    public function update(array $data): bool
    {
        $set = implode(', ', array_map(fn($col) => "$col = :$col", array_keys($data)));
        
        $this->query = "UPDATE {$this->table} SET $set";

        // Tambahkan binding untuk data UPDATE
        foreach ($data as $key => $value) {
            $this->bindings[":$key"] = $value;
        }
        
        // PENTING: Klausa WHERE harus sudah diset sebelumnya via ->where()
        if (empty($this->wheres)) {
            throw new Exception("UPDATE query harus memiliki WHERE clause.");
        }
        
        $this->query .= " WHERE " . implode(' AND ', $this->wheres);

        $stmt = $this->pdo->prepare($this->query);
        return $stmt->execute($this->bindings);
    }

    // Menjalankan DELETE [cite: 56, 57] (Versi perbaikan)
    public function delete(): bool
    {
        $this->query = "DELETE FROM {$this->table}";

        // PENTING: Klausa WHERE harus sudah diset sebelumnya via ->where()
        if (empty($this->wheres)) {
            throw new Exception("DELETE query harus memiliki WHERE clause.");
        }
        
        $this->query .= " WHERE " . implode(' AND ', $this->wheres);

        $stmt = $this->pdo->prepare($this->query);
        return $stmt->execute($this->bindings);
    }
}