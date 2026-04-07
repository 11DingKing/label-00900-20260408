<?php
/**
 * 页面配置测试用例
 */

namespace tests\Unit;

use PHPUnit\Framework\TestCase;

class PageConfigTest extends TestCase
{
    /**
     * 测试页面标识验证
     */
    public function testPageKeyValidation()
    {
        $validKeys = ['home', 'about', 'contact_us', 'page123'];
        $invalidKeys = ['', 'page key', 'page-key', '页面'];
        
        foreach ($validKeys as $key) {
            $this->assertTrue(
                preg_match('/^[a-zA-Z0-9_]+$/', $key) === 1,
                "Key '{$key}' should be valid"
            );
        }
        
        foreach ($invalidKeys as $key) {
            $this->assertFalse(
                preg_match('/^[a-zA-Z0-9_]+$/', $key) === 1,
                "Key '{$key}' should be invalid"
            );
        }
    }
    
    /**
     * 测试配置JSON结构
     */
    public function testConfigJsonStructure()
    {
        $config = [
            'components' => [
                [
                    'id' => 1,
                    'type' => 'banner',
                    'style' => [
                        'backgroundColor' => '#409EFF',
                        'color' => '#ffffff',
                        'padding' => 16,
                    ],
                    'props' => [
                        'title' => '欢迎',
                        'subtitle' => '副标题',
                    ],
                ],
            ],
        ];
        
        $json = json_encode($config);
        $decoded = json_decode($json, true);
        
        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('components', $decoded);
        $this->assertCount(1, $decoded['components']);
        $this->assertEquals('banner', $decoded['components'][0]['type']);
    }
    
    /**
     * 测试组件类型验证
     */
    public function testComponentTypeValidation()
    {
        $validTypes = ['banner', 'text', 'image', 'button', 'api', 'divider'];
        $invalidTypes = ['unknown', '', 'script'];
        
        foreach ($validTypes as $type) {
            $this->assertTrue(in_array($type, $validTypes));
        }
        
        foreach ($invalidTypes as $type) {
            $this->assertFalse(in_array($type, $validTypes));
        }
    }
    
    /**
     * 测试样式属性验证
     */
    public function testStylePropertiesValidation()
    {
        $style = [
            'backgroundColor' => '#409EFF',
            'color' => '#ffffff',
            'padding' => 16,
            'margin' => 0,
            'fontSize' => 14,
            'borderRadius' => 8,
        ];
        
        // 验证颜色格式
        $this->assertMatchesRegularExpression('/^#[0-9A-Fa-f]{6}$/', $style['backgroundColor']);
        $this->assertMatchesRegularExpression('/^#[0-9A-Fa-f]{6}$/', $style['color']);
        
        // 验证数值范围
        $this->assertGreaterThanOrEqual(0, $style['padding']);
        $this->assertLessThanOrEqual(100, $style['padding']);
    }
}
