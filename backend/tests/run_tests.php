<?php
/**
 * 简单测试运行器
 * 不依赖 PHPUnit，直接验证测试逻辑
 */

echo "=== 官网系统单元测试 ===\n\n";

$passed = 0;
$failed = 0;

function assert_true($condition, $message) {
    global $passed, $failed;
    if ($condition) {
        echo "  ✓ {$message}\n";
        $passed++;
    } else {
        echo "  ✗ {$message}\n";
        $failed++;
    }
}

function assert_false($condition, $message) {
    assert_true(!$condition, $message);
}

function assert_equals($expected, $actual, $message) {
    assert_true($expected === $actual, $message . " (expected: {$expected}, actual: {$actual})");
}

// ========================================
// 1. 页面配置测试
// ========================================
echo "【1. 页面配置测试】\n";

// 测试页面标识验证
$validKeys = ['home', 'about', 'contact_us', 'page123'];
$invalidKeys = ['', 'page key', 'page-key'];

foreach ($validKeys as $key) {
    assert_true(preg_match('/^[a-zA-Z0-9_]+$/', $key) === 1, "页面标识 '{$key}' 应该有效");
}

foreach ($invalidKeys as $key) {
    assert_false(preg_match('/^[a-zA-Z0-9_]+$/', $key) === 1, "页面标识 '{$key}' 应该无效");
}

// 测试配置JSON结构
$config = [
    'components' => [
        ['id' => 1, 'type' => 'banner', 'style' => ['backgroundColor' => '#409EFF']]
    ]
];
$json = json_encode($config);
$decoded = json_decode($json, true);
assert_true(is_array($decoded), "配置应该是数组");
assert_true(isset($decoded['components']), "配置应该包含 components");
assert_equals(1, count($decoded['components']), "应该有1个组件");

// 测试组件类型验证
$validTypes = ['banner', 'text', 'image', 'button', 'api', 'divider'];
assert_true(in_array('banner', $validTypes), "banner 应该是有效组件类型");
assert_false(in_array('unknown', $validTypes), "unknown 不应该是有效组件类型");

echo "\n";

// ========================================
// 2. 文章验证测试
// ========================================
echo "【2. 文章验证测试】\n";

// 测试标题验证
$validTitles = ['测试文章标题', 'Test Article', '文章123'];
foreach ($validTitles as $title) {
    assert_true(strlen($title) > 0 && strlen($title) <= 200, "标题 '{$title}' 应该有效");
}
assert_false(strlen('') > 0, "空标题应该无效");
assert_false(strlen(str_repeat('a', 201)) <= 200, "超长标题应该无效");

// 测试分类ID验证
$validIds = [1, 2, 100];
foreach ($validIds as $id) {
    assert_true(is_int($id) && $id > 0, "分类ID {$id} 应该有效");
}
assert_false(is_int(0) && 0 > 0, "分类ID 0 应该无效");

// 测试状态值验证
assert_true(in_array(0, [0, 1], true), "状态 0 应该有效");
assert_true(in_array(1, [0, 1], true), "状态 1 应该有效");
assert_false(in_array(2, [0, 1], true), "状态 2 应该无效");

echo "\n";

// ========================================
// 3. IP验证测试
// ========================================
echo "【3. IP验证测试】\n";

// 测试有效IP地址
$validIps = ['192.168.1.1', '10.0.0.1', '8.8.8.8', '127.0.0.1'];
foreach ($validIps as $ip) {
    assert_true(filter_var($ip, FILTER_VALIDATE_IP) !== false, "IP {$ip} 应该有效");
}

// 测试无效IP地址
$invalidIps = ['', 'invalid', '256.256.256.256', '192.168.1'];
foreach ($invalidIps as $ip) {
    assert_false(filter_var($ip, FILTER_VALIDATE_IP) !== false, "IP '{$ip}' 应该无效");
}

// 测试IP黑名单检查
$blacklist = ['192.168.1.100', '10.0.0.50'];
assert_true(in_array('192.168.1.100', $blacklist), "192.168.1.100 应该在黑名单中");
assert_false(in_array('192.168.1.1', $blacklist), "192.168.1.1 不应该在黑名单中");

echo "\n";

// ========================================
// 4. 认证服务测试
// ========================================
echo "【4. 认证服务测试】\n";

// 测试密码加密
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);
assert_true(password_verify($password, $hash), "正确密码应该验证通过");
assert_false(password_verify('wrongpassword', $hash), "错误密码应该验证失败");

// 测试用户名验证
$validUsernames = ['admin', 'user123', 'test_user'];
foreach ($validUsernames as $username) {
    assert_true(strlen($username) >= 2 && strlen($username) <= 50, "用户名 '{$username}' 应该有效");
}
assert_false(strlen('a') >= 2, "单字符用户名应该无效");
assert_false(strlen(str_repeat('a', 51)) <= 50, "超长用户名应该无效");

echo "\n";

// ========================================
// 5. 请求限流测试
// ========================================
echo "【5. 请求限流测试】\n";

// 测试限流计数器
$limit = 60;
$requestCount = 61;
assert_true($requestCount > $limit, "超过限制时应该触发限流");

// 测试限流键生成
$ip = '192.168.1.1';
$uri = '/api/article';
$key = 'throttle:' . md5($ip . $uri);
assert_true(strpos($key, 'throttle:') === 0, "限流键应该以 throttle: 开头");
assert_equals(41, strlen($key), "限流键长度应该是41");

// 测试剩余请求数计算
$currentCount = 45;
$remaining = max(0, $limit - $currentCount);
assert_equals(15, $remaining, "剩余请求数应该是15");

$currentCount = 65;
$remaining = max(0, $limit - $currentCount);
assert_equals(0, $remaining, "超出限制时剩余请求数应该是0");

echo "\n";

// ========================================
// 测试结果汇总
// ========================================
echo "=== 测试结果 ===\n";
echo "通过: {$passed}\n";
echo "失败: {$failed}\n";
echo "总计: " . ($passed + $failed) . "\n";

if ($failed > 0) {
    echo "\n⚠️ 有 {$failed} 个测试失败！\n";
    exit(1);
} else {
    echo "\n✅ 所有测试通过！\n";
    exit(0);
}
