<?php
// 生成正确的admin123密码哈希值
$password = 'admin123';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

echo "密码: {$password}\n";
echo "哈希值: {$hashedPassword}\n";

// 验证
if (password_verify($password, $hashedPassword)) {
    echo "✓ 哈希验证成功！\n";
} else {
    echo "✗ 哈希验证失败！\n";
}

// 同时验证原始哈希值
$originalHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
if (password_verify('password', $originalHash)) {
    echo "原始哈希对应密码: password\n";
}
if (password_verify('admin123', $originalHash)) {
    echo "原始哈希对应密码: admin123\n";
} else {
    echo "原始哈希不对应admin123\n";
}
?>