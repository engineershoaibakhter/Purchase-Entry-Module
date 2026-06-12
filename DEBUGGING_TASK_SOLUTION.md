# Debugging Task - PHP MySQLi - Complete Solution

## Original Buggy Code

```php
<?php
$conn = mysqli_connect("localhost", "root", "", "test");
$id = $_GET['id'];
$query = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $query);
if($result){
    while($row = mysqli_fetch_assoc($result)){
        echo $row['name'];
    }
}else{
    echo "Query failed";
}
mysqli_close($conn);
?>
```

---

## Issues Identified

### 🔴 **Critical Issues:**

1. **SQL Injection Vulnerability**
   - Direct string interpolation: `WHERE id = $id`
   - Attacker can inject: `1 OR 1=1` or `1; DROP TABLE users;`
   - **Impact**: Complete database compromise

2. **No Input Validation**
   - No type checking on `$_GET['id']`
   - Could receive strings, objects, arrays
   - No bounds checking

3. **No Error Handling**
   - No connection error check
   - Generic error message: "Query failed" (unhelpful)
   - Silent failures possible

4. **Database Error Display**
   - No logging of actual errors
   - Users see vague message
   - Difficult to debug issues

### 🟡 **Important Issues:**

5. **No Security Headers**
   - No CSRF token handling
   - No output escaping
   - XSS vulnerability if data contains HTML

6. **Missing Data Validation**
   - No verify if user exists
   - No check if data is complete
   - Could return incomplete information

7. **Poor Code Structure**
   - Mixing data access and presentation
   - No separation of concerns
   - Difficult to test and maintain

---

## Corrected Solution
<?php

class UserRepository {
    private mysqli $connection;

    public function __construct(string $host, string $user, string $password, string $database) {
        $this->connection = new mysqli($host, $user, $password, $database);

        if ($this->connection->connect_error) {
            throw new RuntimeException('Connection failed: ' . $this->connection->connect_error);
        }

        $this->connection->set_charset('utf8mb4');
    }

    /**
     * Fetch user by ID with full security
     * 
     * @param mixed $id - User ID to fetch
     * @return array|null - User data or null if not found
     * @throws InvalidArgumentException - If ID validation fails
     * @throws RuntimeException - If database operation fails
     */
    public function getUserById($id): ?array {
        // 1. Input Validation
        $this->validateIdInput($id);
        $id = (int)$id;

        // 2. Prepared Statement
        $sql = 'SELECT id, name, email, created_at FROM users WHERE id = ? LIMIT 1';
        $stmt = $this->connection->prepare($sql);

        if (!$stmt) {
            throw new RuntimeException('Prepare failed: ' . $this->connection->error);
        }

        // 3. Bind Parameters
        $stmt->bind_param('i', $id);

        // 4. Execute
        if (!$stmt->execute()) {
            throw new RuntimeException('Execute failed: ' . $stmt->error);
        }

        // 5. Get Results
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        return $user;
    }

    /**
     * Validate ID input
     * 
     * @param mixed $id - The ID to validate
     * @throws InvalidArgumentException - If validation fails
     */
    private function validateIdInput($id): void {
        // Check if empty
        if (empty($id)) {
            throw new InvalidArgumentException('ID cannot be empty');
        }

        // Check if numeric
        if (!is_numeric($id)) {
            throw new InvalidArgumentException('ID must be numeric');
        }

        // Check if positive
        if ((int)$id <= 0) {
            throw new InvalidArgumentException('ID must be positive');
        }

        // Check bounds
        if ((int)$id > PHP_INT_MAX) {
            throw new InvalidArgumentException('ID exceeds maximum value');
        }
    }

    public function __destruct() {
        $this->connection->close();
    }
}

// Usage with try-catch
try {
    // 1. Check if parameter exists
    if (!isset($_GET['id'])) {
        http_response_code(400);
        exit(json_encode(['error' => 'ID parameter required']));
    }

    // 2. Initialize database
    $userRepo = new UserRepository('localhost', 'root', '', 'test');

    // 3. Fetch user
    $user = $userRepo->getUserById($_GET['id']);

    // 4. Handle result
    if ($user) {
        // 5. Output escaping
        $name = htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8');
        
        echo "
        <div>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
        </div>";
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
    }

} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);

} catch (RuntimeException $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode(['error' => 'Database error occurred']);
}
?>
```