<?php
class User {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // 根據帳號或 Email 找使用者
    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // 根據 Google ID 找使用者
    public function findByGoogleId($googleId) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE google_id = ?");
        $stmt->execute([$googleId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // 根據 Email 找使用者
    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // 根據 ID 找使用者
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT id, username, email, full_name, phone, shipping_address, role, google_id, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // 獲取所有使用者
    public function getAll() {
        $stmt = $this->pdo->query("SELECT id, username, email, full_name, phone, role, google_id, created_at FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // 註冊新使用者（一般註冊）
    public function register($data) {
        // 檢查是否已存在
        $check = $this->pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->execute([$data['username'], $data['email']]);
        if ($check->fetch()) {
            return ['success' => false, 'message' => '帳號或 Email 已存在'];
        }
        
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password, email, full_name, phone, shipping_address, role) 
                VALUES (?, ?, ?, ?, ?, ?, 'customer')";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([
            $data['username'],
            $hashedPassword,
            $data['email'],
            $data['full_name'] ?? null,
            $data['phone'] ?? null,
            $data['shipping_address'] ?? null
        ]);
        
        return ['success' => $result, 'message' => $result ? '註冊成功' : '註冊失敗'];
    }
    
    // 註冊或登入 Google 使用者
    public function registerOrLoginGoogle($googleId, $email, $name) {
        // 先檢查 Google ID 是否存在
        $user = $this->findByGoogleId($googleId);
        
        if (!$user) {
            // 檢查 Email 是否存在
            $user = $this->findByEmail($email);
            
            if ($user) {
                // 更新現有使用者的 Google ID
                $stmt = $this->pdo->prepare("UPDATE users SET google_id = ? WHERE id = ?");
                $stmt->execute([$googleId, $user['id']]);
            } else {
                // 建立新使用者
                $username = explode('@', $email)[0];
                // 確保用戶名不重複
                $checkStmt = $this->pdo->prepare("SELECT id FROM users WHERE username = ?");
                $checkStmt->execute([$username]);
                if ($checkStmt->fetch()) {
                    $username = $username . '_' . rand(100, 999);
                }
                
                $stmt = $this->pdo->prepare("INSERT INTO users (username, email, full_name, google_id, role) VALUES (?, ?, ?, ?, 'customer')");
                $stmt->execute([$username, $email, $name, $googleId]);
                $userId = $this->pdo->lastInsertId();
                
                $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }
        
        return $user;
    }
    
    // 登入驗證（一般登入）
    public function login($username, $password) {
        $user = $this->findByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return ['success' => true, 'user' => $user];
        }
        return ['success' => false, 'message' => '帳號或密碼錯誤'];
    }
    
    // 更新使用者資料
    public function update($id, $data) {
        $sql = "UPDATE users SET full_name=?, phone=?, shipping_address=? WHERE id=?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['full_name'],
            $data['phone'],
            $data['shipping_address'],
            $id
        ]);
    }
    
    // 更改密碼
    public function changePassword($id, $oldPassword, $newPassword) {
        $stmt = $this->pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($oldPassword, $user['password'])) {
            $newHashed = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt2 = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            return $stmt2->execute([$newHashed, $id]);
        }
        return false;
    }
}
?>
